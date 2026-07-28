@extends('layouts.etudiant')
@section('title', $video->title)

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card-pro p-3">
                <video src="{{ Storage::url($video->file_path) }}" controls class="w-100 rounded-3"
                    style="height:400px;"></video>
                <h4 class="mt-3">{{ $video->title }}</h4>
                <p>{{ $video->description }}</p>
                <span class="badge bg-light text-dark">{{ $video->schoolClass->name ?? '—' }}</span>
            </div>
        </div>
    </div>
@endsection
