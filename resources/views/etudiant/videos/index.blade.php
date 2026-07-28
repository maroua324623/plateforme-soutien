@extends('layouts.etudiant')
@section('title', 'Mes cours')

@section('content')
    <div class="row g-3">
        @forelse($videos as $video)
            <div class="col-md-4">
                <div class="card-pro p-3 h-100">
                    <video src="{{ Storage::url($video->file_path) }}" controls class="w-100 rounded-3 mb-2"
                        style="height:160px; object-fit:cover;"></video>
                    <h6>{{ $video->title }}</h6>
                    <p class="text-muted small">{{ Str::limit($video->description, 80) }}</p>
                    <span class="badge bg-light text-dark">{{ $video->schoolClass->name ?? '—' }}</span>
                </div>
            </div>
        @empty
            <p class="text-muted">Aucune vidéo disponible.</p>
        @endforelse
    </div>

    <div class="mt-4">{{ $videos->links() }}</div>
@endsection
