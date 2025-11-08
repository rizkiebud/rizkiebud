@extends('admin.layouts.app')
@section('content')
<div class="container-fluid">
    <h2>Service Details</h2>
    <div class="card mt-4">
        <div class="card-body">
            <h4>{{ $service->name }}</h4>
            <p>{{ $service->description }}</p>
            <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection
