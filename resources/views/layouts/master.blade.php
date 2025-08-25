<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Sistem Rekrutmen')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    {{-- Navbar berdasarkan role --}}
    @auth
        @if(Auth::user()->role == 'admin_hrga')
            @include('layouts.navbaradmin')
        @else
            @include('layouts.navbar')
        @endif
    @endauth

    {{-- Konten halaman --}}
    <div class="container mt-4">
        @yield('content')
    </div>

    {{-- Footer --}}
    @include('layouts.footer')

</body>
</html>
