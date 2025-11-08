@extends('admin.layouts.app')
@section('title', 'View About')
@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h2>View About Details</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.about.index') }}">About</a></li>
                <li class="breadcrumb-item active">View</li>
            </ol>
        </nav>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="mb-3">
                <strong>Title:</strong> {{ $about->title }}
            </div>
            <div class="mb-3">
                <strong>Description:</strong><br>{{ $about->description }}
            </div>
            @if($about->vision)
            <div class="mb-3">
                <strong>Vision:</strong><br>{{ $about->vision }}
            </div>
            @endif
            @if($about->mission)
            <div class="mb-3">
                <strong>Mission:</strong><br>{{ $about->mission }}
            </div>
            @endif
            @if($about->image)
            <div class="mb-3">
                <strong>Image:</strong><br>
                <img src="{{ asset('storage/' . $about->image) }}" class="img-thumbnail" style="max-width: 300px;">
            </div>
            @endif
            <a href="{{ route('admin.about.index') }}" class="btn btn-secondary">Back</a>
            <a href="{{ route('admin.about.edit', $about) }}" class="btn btn-warning">Edit</a>
        </div>
    </div>
</div>
@endsection
