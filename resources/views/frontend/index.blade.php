@extends('layouts.frontend')

@section('title', 'Home')

@section('content')
<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <h1 data-aos="fade-up">Professional Business Solutions</h1>
                <p data-aos="fade-up" data-aos-delay="100">
                    We deliver innovative and reliable solutions to help your business grow and succeed in the digital age.
                </p>
                <div data-aos="fade-up" data-aos-delay="200">
                    <a href="{{ route('services') }}" class="btn btn-light btn-lg me-3">
                        <i class="bi bi-briefcase me-2"></i>Our Services
                    </a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-envelope me-2"></i>Contact Us
                    </a>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <img src="https://via.placeholder.com/600x400/2563eb/ffffff?text=Hero+Image" alt="Hero" class="img-fluid rounded shadow-lg">
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
@if($about)
<section class="section bg-light-pattern">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                @if($about->image)
                    <img src="{{ asset('storage/' . $about->image) }}" alt="About" class="img-fluid rounded shadow">
                @else
                    <img src="https://via.placeholder.com/500x400/2563eb/ffffff?text=About+Us" alt="About" class="img-fluid rounded shadow">
                @endif
            </div>
            <div class="col-lg-6">
                <h2 class="mb-4">{{ $about->title }}</h2>
                <p class="text-muted mb-4">{{ $about->description }}</p>

                @if($about->vision)
                <div class="mb-3">
                    <h5><i class="bi bi-eye text-primary me-2"></i>Our Vision</h5>
                    <p class="text-muted">{{ $about->vision }}</p>
                </div>
                @endif

                @if($about->mission)
                <div class="mb-4">
                    <h5><i class="bi bi-flag text-primary me-2"></i>Our Mission</h5>
                    <p class="text-muted">{{ $about->mission }}</p>
                </div>
                @endif

                <a href="{{ route('about') }}" class="btn btn-primary">
                    Learn More <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>
@endif

<!-- Services Section -->
<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Our Services</h2>
            <p>Comprehensive solutions tailored to your business needs</p>
        </div>

        <div class="row g-4">
            @forelse($services as $service)
            <div class="col-lg-4 col-md-6">
                <div class="service-card">
                    <div class="icon">
                        @if($service->icon)
                            <i class="{{ $service->icon }}"></i>
                        @else
                            <i class="bi bi-gear"></i>
                        @endif
                    </div>
                    <h4>{{ $service->name }}</h4>
                    <p>{{ Str::limit($service->description, 120) }}</p>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <p class="text-muted">No services available at the moment.</p>
            </div>
            @endforelse
        </div>

        @if($services->count() > 0)
        <div class="text-center mt-5">
            <a href="{{ route('services') }}" class="btn btn-outline-primary btn-lg">
                View All Services <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
        @endif
    </div>
</section>

<!-- Projects Section -->
<section class="section bg-light-pattern">
    <div class="container">
        <div class="section-title">
            <h2>Our Projects</h2>
            <p>Showcasing our successful implementations</p>
        </div>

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
                    <p class="text-muted mb-3">{{ Str::limit($project->description, 100) }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        @if($project->client)
                            <small class="text-muted">
                                <i class="bi bi-building me-1"></i>{{ $project->client }}
                            </small>
                        @endif
                        <span class="badge">{{ $project->status }}</span>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <p class="text-muted">No projects available at the moment.</p>
            </div>
            @endforelse
        </div>

        @if($projects->count() > 0)
        <div class="text-center mt-5">
            <a href="{{ route('projects') }}" class="btn btn-outline-primary btn-lg">
                View All Projects <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
        @endif
    </div>
</section>

<!-- CTA Section -->
<section class="section" style="background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); color: white;">
    <div class="container text-center">
        <h2 class="mb-4">Ready to Start Your Project?</h2>
        <p class="mb-4 fs-5">Let's work together to bring your ideas to life</p>
        <a href="{{ route('contact') }}" class="btn btn-light btn-lg">
            <i class="bi bi-telephone me-2"></i>Get in Touch
        </a>
    </div>
</section>
@endsection
