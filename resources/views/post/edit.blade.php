@extends('layouts.app')
@section('title', 'Edit Post')
@section('content')

    <div class="container mt-4">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">


                <h6 class="fw-bold mb-4">
                    <i class="bi bi-pencil-square me-1"></i> Edit Post
                </h6>

                <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    @auth


                        <div class="d-flex align-items-start gap-3 mb-3">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center flex-shrink-0"
                                style="width: 36px; height: 36px; font-weight: bold;">
                                {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                            </div>

                            <div class="w-100">
                                <div class="fw-semibold small mb-2">
                                    {{ Auth::user()->name ?? 'User' }}
                                </div>
                            @endauth
                            <textarea name="body" class="form-control border-0 bg-transparent px-0 shadow-none" rows="3" placeholder=""
                                required>{{ $post->body ?? '' }}</textarea>
                        </div>
                    </div>


                    @if (!empty($post->image))
                        <div class="mb-3 ms-5">
                            <img src="{{ asset('/upload/' . $post->image) }}" alt="Current Image" class="img-thumbnail"
                                style="max-width: 120px;">
                        </div>
                    @endif

                    <!-- Choose File Input -->
                    <div class="mb-4 ms-5">
                        <input type="file" name="image" class="form-control form-control-sm w-auto" accept="image/*">
                    </div>


                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('posts.index') }}" class="btn btn-secondary btn-sm px-3">Cancel</a>
                        <button type="submit" class="btn btn-primary btn-sm px-3">Save Changes</button>
                    </div>

                </form>

            </div>
        </div>
    </div>

@endsection
