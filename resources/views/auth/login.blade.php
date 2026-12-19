@extends('layouts.app')
@section('title', 'login')
@section('content')
    <div class="col-md-5 mx-auto mt-5">

        <div class="card">
            <div class="card-body">
                <h3 class="card-title text-center">Login</h3>
                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="" class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" />
                        @error('email')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" />
                        @error('password')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        Login
                    </button>
                    <p class="text-center">Don't have accounnt?<a href="{{ route('register') }}">Register Now</a></p>
            </div>
            </form>
        </div>
    </div>

    </div>
@endsection
