@extends('layouts.app')
@section('title', 'Edit Profile')

@section('content')
    <div class="container mt-4" style="max-width: 720px;">


        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">Edit Profile</h5>

                @if (session('status'))
                    <div class="alert alert-success">
                        {{ session('status') === 'profile-updated' ? 'Profile updated successfully.' : session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div id="avatarPreviewWrap">
                            <x-avatar :user="$user" :size="80" />
                        </div>

                        <div class="flex-grow-1">
                            <label for="avatar" class="form-label fw-medium mb-1">Profile Photo</label>
                            <input id="avatar" name="avatar" type="file"
                                accept="image/jpg,image/jpeg,image/png,image/webp"
                                class="form-control form-control-sm @error('avatar') is-invalid @enderror">
                            @error('avatar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            @if ($user->avatar)
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" name="remove_avatar" value="1"
                                        id="removeAvatar">
                                    <label class="form-check-label text-danger small" for="removeAvatar">
                                        Remove current photo
                                    </label>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label fw-medium">Name</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                            class="form-control @error('name') is-invalid @enderror">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label fw-medium">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}"
                            required class="form-control @error('email') is-invalid @enderror">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                        <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('avatar')?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;

            const wrap = document.getElementById('avatarPreviewWrap');
            const url = URL.createObjectURL(file);
            wrap.innerHTML =
                `<img src="${url}" alt="Preview" class="rounded-circle border" style="width: 80px; height: 80px; object-fit: cover;">`;
        });
    </script>
@endsection
