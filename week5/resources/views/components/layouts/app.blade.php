@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }} | Training Institute</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    <nav class="navbar">
        <a href="{{ url('/') }}" class="brand">Training Institute</a>

        <div>
            @auth
                <a href="{{ route('courses.index') }}"
                    class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
                    Courses
                </a>

                <a href="{{ route('students.index') }}"
                    class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
                    Students
                </a>

                <form action="{{ route('logout') }}" method="POST" class="inline-form">
                    @csrf
                    <button type="submit" class="btn">Log Out</button>
                </form>
            @endauth

            @guest
                <a href="{{ route('register') }}"
                    class="{{ request()->routeIs('register') ? 'active' : '' }}">
                    Register
                </a>

                <a href="{{ route('login') }}"
                    class="{{ request()->routeIs('login') ? 'active' : '' }}">
                    Login
                </a>
            @endguest
        </div>
    </nav>

    <main class="container">
        <x-alert />
        {{ $slot }}
    </main>

    <x-footer />

</body>
</html>