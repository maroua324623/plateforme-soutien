<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Video;
use App\Models\Homework;
use App\Models\HomeworkSubmission;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $stats = [];
        $recentUsers = [];

        if ($user->isAdmin()) {
            $stats = [
                'total_users'        => User::count(),
                'total_professeurs'  => User::where('role', 'professeur')->count(),
                'total_etudiants'    => User::where('role', 'etudiant')->count(),
                'total_videos'       => Video::count(),
                'total_homeworks'    => Homework::count(),
            ];
            $recentUsers = User::latest()->take(5)->get();
        } elseif ($user->isProfesseur()) {
            $stats = [
                'my_videos'    => Video::where('professor_id', $user->id)->count(),
                'my_homeworks' => Homework::where('professor_id', $user->id)->count(),
                'to_grade'     => HomeworkSubmission::whereHas('homework', function ($q) use ($user) {
                    $q->where('professor_id', $user->id);
                })->whereNull('grade')->count(),
            ];
        } else {
            // Étudiant
            $stats = [
                'available_videos'   => Video::count(),
                'pending_homeworks'  => Homework::count(),
                'graded_homeworks'   => HomeworkSubmission::where('student_id', $user->id)
                    ->whereNotNull('grade')->count(),
            ];
        }

        return view('dashboard', compact('stats', 'recentUsers'));
    }
}
