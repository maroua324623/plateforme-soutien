@extends('layouts.professeur')
@section('title', 'Rendus — ' . $homework->title)

@section('content')
    <div class="card-pro p-3">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Étudiant</th>
                    <th>Fichier</th>
                    <th>Note</th>
                    <th>Feedback</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($submissions as $sub)
                    <tr>
                        <td>{{ $sub->student->name }}</td>
                        <td><a href="{{ Storage::url($sub->file_path) }}" target="_blank">Télécharger</a></td>
                        <td colspan="3">
                            <form action="{{ route('professeur.submissions.grade', $sub) }}" method="POST"
                                class="d-flex gap-2 align-items-center">
                                @csrf @method('PATCH')
                                <input type="number" step="0.5" min="0" max="20" name="grade"
                                    value="{{ $sub->grade }}" class="form-control form-control-sm" style="width:80px;"
                                    placeholder="/20">
                                <input type="text" name="feedback" value="{{ $sub->feedback }}"
                                    class="form-control form-control-sm" placeholder="Remarque...">
                                <button class="btn btn-sm btn-brand">Valider</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-muted">Aucun rendu pour ce devoir.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
