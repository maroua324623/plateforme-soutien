<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ChunkedUploadController extends Controller
{
    private const CHUNK_DIR = 'chunks';

    public function uploadChunk(Request $request)
    {
        $request->validate([
            'upload_id'     => ['required', 'string', 'max:64', 'regex:/^[a-zA-Z0-9_\-]+$/'],
            'chunk_index'   => ['required', 'integer', 'min:0'],
            'total_chunks'  => ['required', 'integer', 'min:1', 'max:10000'],
            'chunk'         => ['required', 'file'],
            'original_name' => ['required', 'string', 'max:255'],
        ]);

        $uploadId    = $request->input('upload_id');
        $chunkIndex  = (int) $request->input('chunk_index');
        $totalChunks = (int) $request->input('total_chunks');

        $originalName = $request->input('original_name');
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowedExtensions = ['mp4', 'mov', 'avi', 'mkv', 'webm'];

        if (!in_array($extension, $allowedExtensions, true)) {
            return response()->json([
                'success' => false,
                'message' => "Extension .$extension non autorisée.",
            ], 422);
        }

        $tempDir = storage_path('app/' . self::CHUNK_DIR);
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $tempFilePath = $tempDir . DIRECTORY_SEPARATOR . $uploadId . '.part';

        $maxTotalBytes = 200 * 1024 * 1024;
        $currentSize = file_exists($tempFilePath) ? filesize($tempFilePath) : 0;
        $incomingSize = $request->file('chunk')->getSize();

        if ($currentSize + $incomingSize > $maxTotalBytes) {
            @unlink($tempFilePath);
            return response()->json([
                'success' => false,
                'message' => 'La vidéo dépasse la taille maximale autorisée (200 Mo).',
            ], 422);
        }

        $chunkFile = $request->file('chunk');
        $in = fopen($chunkFile->getRealPath(), 'rb');
        $out = fopen($tempFilePath, 'ab');

        if (!$in || !$out) {
            return response()->json([
                'success' => false,
                'message' => "Impossible d'écrire le fichier temporaire sur le serveur.",
            ], 500);
        }

        stream_copy_to_stream($in, $out);
        fclose($in);
        fclose($out);

        $isLastChunk = ($chunkIndex + 1) >= $totalChunks;

        if (!$isLastChunk) {
            return response()->json([
                'success' => true,
                'done'    => false,
                'message' => "Morceau " . ($chunkIndex + 1) . "/$totalChunks reçu.",
            ]);
        }

        $finalRelativePath = 'videos/' . Str::uuid() . '.' . $extension;

        Storage::disk('public')->makeDirectory('videos');
        $destinationAbsolutePath = storage_path('app/public/' . $finalRelativePath);

        if (!rename($tempFilePath, $destinationAbsolutePath)) {
            return response()->json([
                'success' => false,
                'message' => "Impossible de finaliser l'upload de la vidéo.",
            ], 500);
        }

        return response()->json([
            'success' => true,
            'done'    => true,
            'message' => 'Upload terminé.',
            'path'    => $finalRelativePath,
        ]);
    }

    public function cleanupOrphanChunks(int $olderThanHours = 6): int
    {
        $tempDir = storage_path('app/' . self::CHUNK_DIR);
        if (!is_dir($tempDir)) {
            return 0;
        }

        $deleted = 0;
        $threshold = time() - ($olderThanHours * 3600);

        foreach (glob($tempDir . '/*.part') as $file) {
            if (filemtime($file) < $threshold) {
                @unlink($file);
                $deleted++;
            }
        }

        return $deleted;
    }
}
