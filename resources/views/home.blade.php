@extends('layouts.app')

@section('title', 'Home – FEU Cavite GCCO')

@section('content')

<!-- HERO SECTION -->
<section class="relative w-full h-[550px] flex items-center justify-center">

    <!-- Background Image -->
    <div class="absolute inset-0">
        <img src="{{ asset('images/gcco-bg.jpg') }}"
             alt="GCCO Background"
             class="w-full h-full object-cover opacity-90">
    </div>

    <!-- Dark Overlay -->
    <div class="absolute inset-0 bg-black/20"></div>

    <!-- Centered Foreground Logo/Text -->
    <div class="relative z-10 text-center">
        <img src="{{ asset('images/gcco-logo.png') }}"
             alt="GCCO Logo"
             class="w-[80%] max-w-[900px] mx-auto">
    </div>

</section>

@endsection
