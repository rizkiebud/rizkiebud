@extends('admin.layouts.app')
@section('title', 'Edit Project')
@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Edit Project</h2>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Title *</label>
                    <input type="text" class="form-control" name="title" value="{{ $project->title }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description *</label>
                    <textarea class="form-control" name="description" rows="4" required>{{ $project->description }}</textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Client</label>
                        <input type="text" class="form-control" name="client" value="{{ $project->client }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status *</label>
                        <select class="form-control" name="status" required>
                            <option value="ongoing" {{ $project->status == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                            <option value="completed" {{ $project->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="pending" {{ $project->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Start Date</label>
                        <input type="date" class="form-control" name="start_date" value="{{ $project->start_date?->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">End Date</label>
                        <input type="date" class="form-control" name="end_date" value="{{ $project->end_date?->format('Y-m-d') }}">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Image</label>
                    @if($project->image)
                    <div class="mb-2"><img src="{{ asset('storage/' . $project->image) }}" class="img-thumbnail" style="max-width: 200px;"></div>
                    @endif
                    <input type="file" class="form-control" name="image">
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
