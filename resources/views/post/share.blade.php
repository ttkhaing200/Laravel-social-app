@extends('layouts.app')
@section('title', 'Share Post')
@section('content')

    <div class="container mt-4">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                <h6 class="fw-bold mb-4">
                    <i class="bi bi-share me-1"></i> Share Post
                </h6>

                <form action="{{ route('posts.share', $post) }}" method="POST">
                    @csrf

                    @auth
                        <div class="d-flex align-items-start gap-3 mb-3">
                            <x-avatar :user="Auth::user()" :size="36" />

                            <div class="w-100">
                                <div class="fw-semibold small mb-2">
                                    {{ Auth::user()->name ?? 'User' }}
                                </div>
                                <textarea name="body" class="form-control border-0 bg-transparent px-0 shadow-none" rows="3"
                                    placeholder="Say something..."></textarea>
                            </div>
                        </div>
                    @endauth

                    <!-- မူရင်း Post Preview Box -->
                    <div class="border rounded p-3 mb-4 ms-5 bg-light">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <x-avatar :user="$post->user" :size="28" />
                            <div class="fw-semibold small">{{ $post->user->name ?? 'User' }}</div>
                        </div>
                        <p class="mt-2 mb-2 small">{{ $post->body }}</p>

                        @if (!empty($post->image))
                            <img src="{{ asset('/upload/' . $post->image) }}" alt="Post Image" class="img-thumbnail"
                                style="max-width: 140px;">
                        @endif
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('posts.index') }}" class="btn btn-secondary btn-sm px-3">Cancel</a>
                        <button type="submit" class="btn btn-primary btn-sm px-3">Share Now</button>
                    </div>

                </form>

            </div>
        </div>
    </div>

@endsection
