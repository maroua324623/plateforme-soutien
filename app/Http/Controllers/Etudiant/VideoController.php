<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Support\Facades\Auth;

class VideoController extends Controller
{
    public function index()
    {
        $student = Auth::user();

        $videos = Video::where(function ($q) use ($student) {
            $q->whereNull('level_id')->orWhere('level_id', $student->level_id);
        })
            ->where(function ($q) use ($student) {
                $q->whereNull('stream_id')->orWhere('stream_id', $student->stream_id);
            })
            ->with(['professor', 'level', 'stream'])
            ->latest()
            ->paginate(9);

        return view('etudiant.videos.index', compact('videos'));
    }

    public function show(Video $video)
    {
        return view('etudiant.videos.show', compact('video'));
    }
}
