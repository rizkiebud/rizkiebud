@extends('admin.layouts.app')
@section('content')
<div class="container-fluid">
    <h2>Project: {{ $project->title }}</h2>
    <div class="card mt-4">
        <div class="card-body">
            <p>{{ $project->description }}</p>
            <p><strong>Client:</strong> {{ $project->client }}</p>
            <p><strong>Status:</strong> {{ $project->status }}</p>
            <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection
