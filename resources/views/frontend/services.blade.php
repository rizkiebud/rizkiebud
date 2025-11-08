@extends('layouts.frontend')

@section('title', 'Our Services')

@section('content')
<section class="hero">
    <div class="container text-center">
        <h1>Our Services</h1>
        <p>Comprehensive solutions to drive your business forward</p>
    </div>
</section>

<section class="section">
    <div class="container">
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
                    <p>{{ $service->description }}</p>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <div class="py-5">
                    <i class="bi bi-inbox fs-1 text-muted"></i>
                    <p class="text-muted mt-3">No services available at the moment.</p>
                </div>
            </div>
            @endforelse
        </div>

        @if($services->hasPages())
        <div class="mt-5">
            {{ $services->links() }}
        </div>
        @endif
    </div>
</section>
@endsection
