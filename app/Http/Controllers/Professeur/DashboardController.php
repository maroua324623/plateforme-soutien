<?php

namespace App\Http\Controllers\Professeur;

use App\Http\Controllers\Controller;
use App\Models\Homework;
use App\Models\HomeworkSubmission;
use App\Models\Video;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the professor dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $prof = Auth::user();

        // Statistiques du professeur
        $stats = [
            'videos' => Video::where('professor_id', $prof->id)->count(),
            'homeworks' => Homework::where('professor_id', $prof->id)->count(),
            'a_corriger' => HomeworkSubmission::whereHas('homework', function ($query) use ($prof) {
                $query->where('professor_id', $prof->id);
            })->whereNull('grade')->count(),
        ];

        // Vidéos récentes
        $recentVideos = Video::where('professor_id', $prof->id)
            ->latest()
            ->take(5)
            ->get();

        // Devoirs récents
        $recentHomeworks = Homework::where('professor_id', $prof->id)
            ->latest()
            ->take(5)
            ->get();

        // Soumissions récentes à corriger
        $recentSubmissions = HomeworkSubmission::whereHas('homework', function ($query) use ($prof) {
            $query->where('professor_id', $prof->id);
        })
            ->whereNull('grade')
            ->latest()
            ->take(10)
            ->get();

        return view('professeur.dashboard', compact(
            'stats',
            'recentVideos',
            'recentHomeworks',
            'recentSubmissions'
        ));
    }
}
