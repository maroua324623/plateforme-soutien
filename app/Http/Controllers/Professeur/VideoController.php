<?php

namespace App\Http\Controllers\Professeur;

use App\Models\Level;
use App\Models\Stream;
use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    public function index(Request $request)
    {
        $classes = SchoolClass::orderBy('name')->get();

        $videos = Video::query()
            ->where('professor_id', Auth::id())
            ->with('schoolClass', 'level', 'stream')
            ->when($request->search, function ($query) use ($request) {
                return $query->where('title', 'like', '%' . $request->search . '%');
            })
            ->when($request->class_id, function ($query) use ($request) {
                return $query->where('class_id', $request->class_id);
            })
            ->when($request->level_id, function ($query) use ($request) {
                return $query->where('level_id', $request->level_id);
            })
            ->when($request->stream_id, function ($query) use ($request) {
                return $query->where('stream_id', $request->stream_id);
            })
            ->orderBy('created_at', $request->sort === 'oldest' ? 'asc' : 'desc')
            ->paginate(9)
            ->withQueryString();

        return view('professeur.videos.index', compact('videos', 'classes'));
    }

    public function create()
    {
        $classes = SchoolClass::orderBy('name')->get();
        $levels = Level::orderBy('order')->get();
        $streams = Stream::orderBy('name')->get();

        return view('professeur.videos.create', compact('classes', 'levels', 'streams'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'class_id'    => 'nullable|exists:school_classes,id',
            'level_id'    => 'nullable|exists:levels,id',
            'stream_id'   => 'nullable|exists:streams,id',
            'video_path'  => 'required|string',
        ]);

        if (
            !Storage::disk('public')->exists($data['video_path'])
            || !str_starts_with($data['video_path'], 'videos/')
        ) {
            return back()->withErrors(['video_path' => 'Fichier vidéo invalide.']);
        }

        Video::create([
            'title'        => $data['title'],
            'description'  => $data['description'] ?? null,
            'class_id'     => $data['class_id'] ?? null,
            'professor_id' => Auth::id(),
            'file_path'    => $data['video_path'],
            'level_id'     => $data['level_id'] ?? null,
            'stream_id'    => $data['stream_id'] ?? null,
        ]);

        return redirect()->route('professeur.videos.index')
            ->with('success', 'Vidéo publiée avec succès.');
    }

    public function edit(Video $video)
    {
        abort_unless($video->professor_id === Auth::id(), 403);

        $levels = Level::orderBy('order')->get();
        $streams = Stream::orderBy('name')->get();

        return view('professeur.videos.edit', compact('video', 'levels', 'streams'));
    }

    public function update(Request $request, Video $video)
    {
        abort_unless($video->professor_id === Auth::id(), 403);

        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'class_id'    => 'nullable|exists:school_classes,id',
            'level_id'    => 'nullable|exists:levels,id',
            'stream_id'   => 'nullable|exists:streams,id',
            'video_path'  => 'nullable|string',  // ← CHUNKED UPLOAD
            'video_file'  => 'nullable|file|mimetypes:video/mp4,video/quicktime,video/x-msvideo|max:204800',
        ]);

        // 1. Chunked upload (nouveau fichier via video_path)
        if ($request->filled('video_path')) {
            if ($video->file_path && Storage::disk('public')->exists($video->file_path)) {
                Storage::disk('public')->delete($video->file_path);
            }
            if (
                !Storage::disk('public')->exists($request->video_path)
                || !str_starts_with($request->video_path, 'videos/')
            ) {
                return back()->withErrors(['video_path' => 'Fichier vidéo invalide.']);
            }
            $data['file_path'] = $request->video_path;
        }
        // 2. Upload direct (fallback)
        elseif ($request->hasFile('video_file')) {
            if ($video->file_path && Storage::disk('public')->exists($video->file_path)) {
                Storage::disk('public')->delete($video->file_path);
            }
            $path = $request->file('video_file')->store('videos', 'public');
            $data['file_path'] = $path;
        }

        $video->update($data);

        return redirect()->route('professeur.videos.index')
            ->with('success', 'Vidéo mise à jour avec succès.');
    }

    public function destroy(Video $video)
    {
        abort_unless($video->professor_id === Auth::id(), 403);

        if ($video->file_path && Storage::disk('public')->exists($video->file_path)) {
            Storage::disk('public')->delete($video->file_path);
        }
        $video->delete();

        return back()->with('success', 'Vidéo supprimée.');
    }
}
