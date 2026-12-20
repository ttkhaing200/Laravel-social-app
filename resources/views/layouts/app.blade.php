<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','MyBook')</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
<div class="container-fluid">
    <nav class="navbar navbar-expand-sm navbar-dark bg-dark">
        <div class="container">
            <a href="{{ route('posts.index') }}" class="navbar-brand">MyBook</a>
        </div>
        <div class="collapse navbar-collapse" id="collapsibleNavId">
            <ul class="navbar-nav me-auto mt-2 mt-lg-0 align-items-sm-center">
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('posts.index') }}" aria-current="page">Home</a>
                </li>

                @auth
                    <li class="nav-item">
                        <a class="nav-link active text-nowrap" href="{{ route('posts.show') }}" aria-current="page">
                            <i class="bi bi-plus-lg"></i>Post
                        </a>
                    </li>

                    <li class="nav-item dropdown">
                        <a
                            class="nav-link dropdown-toggle text-white d-inline-flex align-items-center gap-2 text-nowrap"
                            href="#"
                            id="dropdownId"
                            data-bs-toggle="dropdown"
                            aria-haspopup="true"
                            aria-expanded="false"
                        >
                            <x-avatar :user="Auth::user()" :size="28" />
                            <span>{{ Auth::user()->name }}</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownId">
                            <a class="dropdown-item" href="{{ route('profile.show') }}">Profile</a>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item">Logout</button>
                            </form>
                        </div>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('login') }}" aria-current="page">Login</a>
                    </li>
                @endauth
            </ul>
        </div>
    </nav>

    <div class="container" style="max-width: 1200px">
        @yield('content')
    </div>
</div>
</body>
</html>
