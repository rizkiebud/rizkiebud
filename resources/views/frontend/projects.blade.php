@extends('layouts.frontend')

@section('title', 'Our Projects')

@section('content')
<section class="hero">
    <div class="container text-center">
        <h1>Our Projects</h1>
        <p>Explore our portfolio of successful implementations</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-4">
            @forelse($projects as $project)
            <div class="col-lg-4 col-md-6">
                <div class="project-card">
                    @if($project->image)
                        <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}">
                    @else
                        <img src="https://via.placeholder.com/400x300/2563eb/ffffff?text={{ urlencode($project->title) }}" alt="{{ $project->title }}">
                    @endif
                    <h4>{{ $project->title }}</h4>
                    <p class="text-muted mb-3">{{ $project->description }}</p>

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        @if($project->client)
                            <small class="text-muted">
                                <i class="bi bi-building me-1"></i>{{ $project->client }}
                            </small>
                        @endif
                        <span class="badge">{{ $project->status }}</span>
                    </div>

                    @if($project->start_date)
                        <small class="text-muted">
                            <i class="bi bi-calendar me-1"></i>
                            {{ $project->start_date->format('M Y') }}
                            @if($project->end_date)
                                - {{ $project->end_date->format('M Y') }}
                            @endif
                        </small>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <div class="py-5">
                    <i class="bi bi-folder fs-1 text-muted"></i>
                    <p class="text-muted mt-3">No projects available at the moment.</p>
                </div>
            </div>
            @endforelse
        </div>

        @if($projects->hasPages())
        <div class="mt-5">
            {{ $projects->links() }}
        </div>
        @endif
    </div>
</section>
@endsection
