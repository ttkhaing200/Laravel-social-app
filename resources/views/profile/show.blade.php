@extends('layouts.app')
@section('title', 'Profile')

@section('content')
    <div class="container mt-4">
        <div class="mb-3">
            <a href="{{ route('posts.index') }}" class="btn btn-sm btn-outline-secondary">
                &larr; Back to Home
            </a>
        </div>

        @if (session('status') === 'profile-updated')
            <div class="alert alert-success">Profile updated successfully.</div>
        @endif

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <x-avatar :user="$user" :size="64" />
                    <div>
                        <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                        <p class="text-muted small mb-0">{{ $user->email }}</p>
                    </div>
                </div>
                <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-primary">Edit Profile</a>
            </div>
        </div>
    </div>
@endsection
