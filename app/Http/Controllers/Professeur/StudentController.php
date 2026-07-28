<?php

namespace App\Http\Controllers\Professeur;

use App\Http\Controllers\Controller;
use App\Models\Level;
use App\Models\Stream;
use App\Models\User;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        // Récupérer les niveaux et filières pour le filtre
        $levels = Level::orderBy('order')->get();
        $streams = Stream::orderBy('name')->get();

        // Requête de base
        $students = User::where('role', 'etudiant');

        // Filtrer par niveau
        if ($request->filled('level_id')) {
            $students->where('level_id', $request->level_id);
        }

        // Filtrer par filière
        if ($request->filled('stream_id')) {
            $students->where('stream_id', $request->stream_id);
        }

        $students = $students->with(['level', 'stream'])->latest()->paginate(15);

        return view('professeur.students.index', compact('students', 'levels', 'streams'));
    }

    public function show($id)
    {
        $student = User::with(['level', 'stream'])->findOrFail($id);
        return view('professeur.students.show', compact('student'));
    }
}
