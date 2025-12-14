<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'FEU Cavite – GCCO')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-white">

<div class="w-full bg-green-800 text-white py-2 text-center text-sm">
    Guidance Counseling and Career Office
</div>

<header class="bg-white shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        <div class="flex items-center gap-3">
            <img src="{{ asset('images/feu-guidance-logo.png') }}" class="h-10">
            <span class="font-semibold text-green-800 text-xl">FEU CAVITE</span>
        </div>

        <nav>
            <ul class="flex gap-6 text-sm">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('about') }}">About Us</a></li>
                <li><a href="{{ route('portal') }}">Portal</a></li>
            </ul>
        </nav>

    </div>
</header>

<main class="max-w-7xl mx-auto px-6 mt-6">
    @yield('content')
</main>

</body>
</html>
