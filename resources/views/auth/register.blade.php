@extends('layouts.app')
@section('title', 'register')
@section('content')
    <div class="col-md-5 mx-auto mt-5">

        <div class="card">
            <div class="card-body">
                <h3 class="card-title text-center">Create Account</h3>
                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="" class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" value="{{ old('name') }}" />
                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" value="{{ old('email') }}" />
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

                    <div class="mb-3">
                        <label for="" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" name="password_confirmation" />
                        @error('password')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="container text-center">
                        <button type="submit" class="btn btn-primary w-100">
                            Register
                        </button>
                    </div>
                    <p class="text-center">Already have accounnt?<a href="{{ route('login') }}">Login Here</a></p>
            </div>
            </form>
        </div>
    </div>

    </div>
@endsection
