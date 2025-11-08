@extends('layouts.frontend')

@section('title', 'About Us')

@section('content')
<section class="hero">
    <div class="container text-center">
        <h1>About Us</h1>
        <p>Learn more about our company and what we do</p>
    </div>
</section>

@if($about)
<section class="section">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-lg-6 mb-4 mb-lg-0">
                @if($about->image)
                    <img src="{{ asset('storage/' . $about->image) }}" alt="About" class="img-fluid rounded shadow-lg">
                @else
                    <img src="https://via.placeholder.com/600x400/2563eb/ffffff?text=About+Us" alt="About" class="img-fluid rounded shadow-lg">
                @endif
            </div>
            <div class="col-lg-6">
                <h2 class="mb-4">{{ $about->title }}</h2>
                <p class="text-muted fs-5">{{ $about->description }}</p>
            </div>
        </div>

        @if($about->vision || $about->mission)
        <div class="row g-4 mt-5">
            @if($about->vision)
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon bg-primary bg-opacity-10 rounded p-3 me-3">
                                <i class="bi bi-eye text-primary fs-3"></i>
                            </div>
                            <h3 class="mb-0">Our Vision</h3>
                        </div>
                        <p class="text-muted mb-0">{{ $about->vision }}</p>
                    </div>
                </div>
            </div>
            @endif

            @if($about->mission)
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon bg-primary bg-opacity-10 rounded p-3 me-3">
                                <i class="bi bi-flag text-primary fs-3"></i>
                            </div>
                            <h3 class="mb-0">Our Mission</h3>
                        </div>
                        <p class="text-muted mb-0">{{ $about->mission }}</p>
                    </div>
                </div>
            </div>
            @endif
        </div>
        @endif
    </div>
</section>
@else
<section class="section">
    <div class="container text-center">
        <div class="py-5">
            <i class="bi bi-info-circle fs-1 text-muted"></i>
            <p class="text-muted mt-3">About information is not available at the moment.</p>
        </div>
    </div>
</section>
@endif

<!-- Team or Additional Info Section -->
<section class="section bg-light-pattern">
    <div class="container">
        <div class="section-title">
            <h2>Why Choose Us</h2>
            <p>What makes us different from others</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-3 col-md-6 text-center">
                <div class="mb-3">
                    <i class="bi bi-award text-primary" style="font-size: 3rem;"></i>
                </div>
                <h5>Quality Service</h5>
                <p class="text-muted">We deliver high-quality solutions that exceed expectations</p>
            </div>

            <div class="col-lg-3 col-md-6 text-center">
                <div class="mb-3">
                    <i class="bi bi-people text-primary" style="font-size: 3rem;"></i>
                </div>
                <h5>Expert Team</h5>
                <p class="text-muted">Our team consists of experienced professionals</p>
            </div>

            <div class="col-lg-3 col-md-6 text-center">
                <div class="mb-3">
                    <i class="bi bi-clock text-primary" style="font-size: 3rem;"></i>
                </div>
                <h5>On-Time Delivery</h5>
                <p class="text-muted">We respect deadlines and deliver projects on time</p>
            </div>

            <div class="col-lg-3 col-md-6 text-center">
                <div class="mb-3">
                    <i class="bi bi-headset text-primary" style="font-size: 3rem;"></i>
                </div>
                <h5>24/7 Support</h5>
                <p class="text-muted">Round-the-clock support for all your needs</p>
            </div>
        </div>
    </div>
</section>
@endsection
