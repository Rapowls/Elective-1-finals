@extends('layouts.app')

@section('title', 'Portal Login')

@section('content')

<div class="min-h-screen flex items-center justify-center">

    <div class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-md animate-fadeIn">

        <h2 class="text-2xl font-bold text-center mb-6">Login</h2>

        {{-- LOGIN FORM --}}
        <form action="{{ route('login.submit') }}" method="POST">
            @csrf

            {{-- EMAIL --}}
            <label class="block mb-2 font-medium">Email</label>
            <input 
                type="email" 
                name="email"
                class="w-full border rounded-lg px-3 py-2 mb-4"
                placeholder="Enter your email"
                required
            >

            {{-- PASSWORD --}}
            <label class="block mb-2 font-medium">Password</label>
            <input 
                type="password" 
                name="password"
                class="w-full border rounded-lg px-3 py-2 mb-4"
                placeholder="Enter your password"
                required
            >

            {{-- SHOW ERRORS --}}
            @if ($errors->any())
                <div class="text-red-600 text-sm mb-4">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- LOGIN BUTTON --}}
            <button 
                type="submit"
                class="w-full bg-green-700 text-white py-3 rounded-lg hover:bg-green-800 mb-4"
            >
                Login
            </button>
        </form>

        {{-- CLOSE BUTTON --}}
        <a href="{{ route('home') }}" class="block text-center mt-6 text-gray-600 hover:underline">
            Close
        </a>

    </div>

</div>

@endsection
