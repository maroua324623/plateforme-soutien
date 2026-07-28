<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Models\Homework;
use App\Models\HomeworkSubmission;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class HomeworkController extends Controller
{
    public function index()
    {
        $student = Auth::user(); // ← MODIFICATION ICI

        $homeworks = Homework::where(function ($q) use ($student) {
            $q->whereNull('level_id')->orWhere('level_id', $student->level_id);
        })
            ->where(function ($q) use ($student) {
                $q->whereNull('stream_id')->orWhere('stream_id', $student->stream_id);
            })
            ->with(['professor', 'level', 'stream'])
            ->latest()
            ->paginate(9);

        $submissions = HomeworkSubmission::where('student_id', $student->id)
            ->pluck('homework_id')
            ->toArray();

        return view('etudiant.homeworks.index', compact('homeworks', 'submissions'));
    }

    public function show(Homework $homework)
    {
        $submission = HomeworkSubmission::where('homework_id', $homework->id)
            ->where('student_id', Auth::id())
            ->first();

        return view('etudiant.homeworks.show', compact('homework', 'submission'));
    }

    public function submit(Request $request, Homework $homework)
    {
        $request->validate([
            'file'     => 'required|file|max:5120',
            'comment'  => 'nullable|string|max:500',
        ]);

        // Vérifier si déjà rendu
        $existing = HomeworkSubmission::where('homework_id', $homework->id)
            ->where('student_id', Auth::id())
            ->first();

        if ($existing) {
            return back()->with('error', 'Vous avez déjà rendu ce devoir.');
        }

        $path = $request->file('file')->store('submissions', 'public');

        $submission = HomeworkSubmission::create([
            'homework_id' => $homework->id,
            'student_id'  => Auth::id(),
            'file_path'   => $path,
            'comment'     => $request->comment,
        ]);

        // 🔔 NOTIFICATION POUR LE PROFESSEUR
        Notification::create([
            'user_id' => $homework->professor_id,
            'type'    => 'submission',
            'message' => Auth::user()->name . ' a rendu le devoir "' . $homework->title . '".',
            'link'    => route('professeur.submissions.index', $homework),
        ]);

        return redirect()->route('etudiant.homeworks.index')
            ->with('success', 'Devoir rendu avec succès !');
    }
}
