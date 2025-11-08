@extends('admin.layouts.app')
@section('title', 'Edit Service')
@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Edit Service</h2>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Service Name *</label>
                    <input type="text" class="form-control" name="name" value="{{ old('name', $service->name) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description *</label>
                    <textarea class="form-control" name="description" rows="4" required>{{ old('description', $service->description) }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Icon</label>
                    <input type="text" class="form-control" name="icon" value="{{ old('icon', $service->icon) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Image</label>
                    @if($service->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $service->image) }}" class="img-thumbnail" style="max-width: 200px;">
                    </div>
                    @endif
                    <input type="file" class="form-control" name="image">
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
