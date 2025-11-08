@extends('admin.layouts.app')
@section('content')
<div class="container-fluid">
    <h2>User: {{ $user->name }}</h2>
    <div class="card mt-4">
        <div class="card-body">
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Created:</strong> {{ $user->created_at->format('d M Y') }}</p>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection
