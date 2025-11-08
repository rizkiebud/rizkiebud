@extends('admin.layouts.app')
@section('content')
<div class="container-fluid">
    <h2>Contact Message</h2>
    <div class="card mt-4">
        <div class="card-body">
            <div class="mb-3"><strong>From:</strong> {{ $contact->name }} ({{ $contact->email }})</div>
            <div class="mb-3"><strong>Phone:</strong> {{ $contact->phone ?? 'N/A' }}</div>
            <div class="mb-3"><strong>Subject:</strong> {{ $contact->subject }}</div>
            <div class="mb-3"><strong>Message:</strong><br>{{ $contact->message }}</div>
            <div class="mb-3"><strong>Status:</strong> <span class="badge bg-info">{{ $contact->status }}</span></div>
            <div class="mb-3"><strong>Received:</strong> {{ $contact->created_at->format('d M Y H:i') }}</div>
            <a href="{{ route('admin.contacts.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection
