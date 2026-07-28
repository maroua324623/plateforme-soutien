<?php

namespace App\Http\Controllers\Professeur;

use App\Http\Controllers\Controller;
use App\Models\Homework;
use App\Models\HomeworkSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubmissionController extends Controller
{
    public function index(Homework $homework)
    {
        abort_unless($homework->professor_id === Auth::id(), 403);

        $submissions = $homework->submissions()->with('student')->latest()->get();

        return view('professeur.submissions.index', compact('homework', 'submissions'));
    }

    public function grade(Request $request, HomeworkSubmission $submission)
    {
        abort_unless($submission->homework->professor_id === Auth::id(), 403);

        $data = $request->validate([
            'grade'    => 'required|numeric|min:0|max:20',
            'feedback' => 'nullable|string',
        ]);

        $submission->update($data);

        return back()->with('success', 'Devoir corrigé.');
    }
}
