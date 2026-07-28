<?php

namespace App\Http\Controllers\Professeur;

use App\Models\Level;
use App\Models\Stream;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Models\Homework;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeworkController extends Controller
{
    public function index(Request $request)
    {
        $classes = SchoolClass::orderBy('name')->get();

        $homeworks = Homework::query()
            ->where('professor_id', Auth::id())
            ->with('schoolClass', 'level', 'stream')
            ->withCount('submissions')
            ->when($request->search, fn($q) => $q->where('title', 'like', '%' . $request->search . '%'))
            ->when($request->class_id, fn($q) => $q->where('class_id', $request->class_id))
            ->when($request->level_id, fn($q) => $q->where('level_id', $request->level_id))
            ->when($request->stream_id, fn($q) => $q->where('stream_id', $request->stream_id))
            ->orderBy('created_at', $request->sort === 'oldest' ? 'asc' : 'desc')
            ->paginate(9)
            ->withQueryString();

        return view('professeur.homeworks.index', compact('homeworks', 'classes'));
    }

    public function create()
    {
        $classes = SchoolClass::orderBy('name')->get();
        $levels = Level::orderBy('order')->get();
        $streams = Stream::orderBy('name')->get();

        return view('professeur.homeworks.create', compact('classes', 'levels', 'streams'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'class_id'    => 'nullable|exists:school_classes,id',
            'level_id'    => 'nullable|exists:levels,id',
            'stream_id'   => 'nullable|exists:streams,id',
            'due_date'    => 'required|date|after:today',
            'attachment'  => 'nullable|file|max:10240',
        ]);

        $filePath = null;
        if ($request->hasFile('attachment')) {
            $filePath = $request->file('attachment')->store('homeworks', 'public');
        }

        Homework::create([
            'title'        => $data['title'],
            'description'  => $data['description'] ?? null,
            'class_id'     => $data['class_id'] ?? null,
            'level_id'     => $data['level_id'] ?? null,
            'stream_id'    => $data['stream_id'] ?? null,
            'due_date'     => $data['due_date'],
            'file_path'    => $filePath,
            'professor_id' => Auth::id(),
        ]);

        return redirect()->route('professeur.homeworks.index')
            ->with('success', 'Devoir créé avec succès.');
    }

    public function edit(Homework $homework)
    {
        abort_unless($homework->professor_id === Auth::id(), 403);

        $classes = SchoolClass::orderBy('name')->get();
        $levels = Level::orderBy('order')->get();
        $streams = Stream::orderBy('name')->get();

        return view('professeur.homeworks.edit', compact('homework', 'classes', 'levels', 'streams'));
    }

    public function update(Request $request, Homework $homework)
    {
        abort_unless($homework->professor_id === Auth::id(), 403);

        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'class_id'    => 'nullable|exists:school_classes,id',
            'level_id'    => 'nullable|exists:levels,id',
            'stream_id'   => 'nullable|exists:streams,id',
            'due_date'    => 'required|date',
            'attachment'  => 'nullable|file|max:10240',
        ]);

        if ($request->hasFile('attachment')) {
            if ($homework->file_path && Storage::disk('public')->exists($homework->file_path)) {
                Storage::disk('public')->delete($homework->file_path);
            }
            $data['file_path'] = $request->file('attachment')->store('homeworks', 'public');
        }

        $homework->update($data);

        return redirect()->route('professeur.homeworks.index')
            ->with('success', 'Devoir mis à jour avec succès.');
    }

    public function destroy(Homework $homework)
    {
        abort_unless($homework->professor_id === Auth::id(), 403);

        if ($homework->file_path && Storage::disk('public')->exists($homework->file_path)) {
            Storage::disk('public')->delete($homework->file_path);
        }
        $homework->delete();

        return back()->with('success', 'Devoir supprimé.');
    }
}
