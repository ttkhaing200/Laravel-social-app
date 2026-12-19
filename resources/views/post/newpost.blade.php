@extends('layouts.app')
@section('title', 'newpost')
@section('content')

    <div class="card">
        <div class="card-body">
            <form action="{{ route('posts.store') }}" enctype="multipart/form-data" method="POST">
                @csrf

                <div class="d-flex gap-2 mb-3">
                    <div class="avatar">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>

                    <textarea class="form-control" name="body" rows="3" placeholder="What's on your mind?"></textarea>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <label class="btn btn-outline-secondary btn-sm mb-0">
                        <i class="bi bi-image"></i> Photo
                        <input type="file" name="image" class="d-none">
                    </label>

                    <div class="d-flex gap-2">

                        <a href="{{ route('posts.index') }}" class="btn btn-secondary">
                            <i class="bi bi-house-door"></i> Home
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send"></i> Post
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection
