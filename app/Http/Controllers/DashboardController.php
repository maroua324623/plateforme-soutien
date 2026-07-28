<?php

namespace App\Http\Controllers;

use App\Models\User;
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
                'total_homeworks'    => 0, // remplace par Homework::count() une fois le modèle créé
            ];
            $recentUsers = User::latest()->take(5)->get();
        } elseif ($user->isProfesseur()) {
            $stats = [
                'my_videos'    => 0, // Video::where('professor_id', $user->id)->count()
                'my_homeworks' => 0, // Homework::where('professor_id', $user->id)->count()
                'to_grade'     => 0, // HomeworkSubmission::whereNull('grade')->count()
            ];
        } else {
            $stats = [
                'available_videos'   => 0,
                'pending_homeworks'  => 0,
                'graded_homeworks'   => 0,
            ];
        }

        return view('dashboard', compact('stats', 'recentUsers'));
    }
}
