<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Models\Homework;
use App\Models\HomeworkSubmission;
use App\Models\Video;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $etudiant = Auth::user();

        // ===== VIDÉOS FILTRÉES =====
        $videosQuery = Video::with('professor', 'level', 'stream');

        // Filtrer par niveau
        if ($etudiant->level_id) {
            $videosQuery->where(function ($q) use ($etudiant) {
                $q->where('level_id', $etudiant->level_id)
                    ->orWhereNull('level_id');
            });
        }

        // Filtrer par filière
        if ($etudiant->stream_id) {
            $videosQuery->where(function ($q) use ($etudiant) {
                $q->where('stream_id', $etudiant->stream_id)
                    ->orWhereNull('stream_id');
            });
        }

        $videos = $videosQuery->latest()->get();

        // ===== DEVOIRS FILTRÉS =====
        $homeworksQuery = Homework::with('professor', 'level', 'stream');

        if ($etudiant->level_id) {
            $homeworksQuery->where(function ($q) use ($etudiant) {
                $q->where('level_id', $etudiant->level_id)
                    ->orWhereNull('level_id');
            });
        }

        if ($etudiant->stream_id) {
            $homeworksQuery->where(function ($q) use ($etudiant) {
                $q->where('stream_id', $etudiant->stream_id)
                    ->orWhereNull('stream_id');
            });
        }

        $homeworks = $homeworksQuery->latest()->get();

        // ===== STATISTIQUES =====
        $stats = [
            'videos' => $videos->count(),
            'homeworks' => $homeworks->count(),
            'submissions' => HomeworkSubmission::where('student_id', $etudiant->id)->count(),
        ];

        $recentVideos = $videos->take(5);
        $recentHomeworks = $homeworks->take(5);

        return view('etudiant.dashboard', compact(
            'etudiant',
            'stats',
            'recentVideos',
            'recentHomeworks'
        ));
    }
}
