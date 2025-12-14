@extends('layouts.app')

@section('content')
    @include('partials.about-content')

<h2 class="text-2xl font-bold mb-4">Announcements</h2>

@forelse ($announcements as $announcement)
    <div class="bg-white rounded-xl shadow p-4 mb-4">
        <h4 class="font-semibold text-lg">{{ $announcement->header }}</h4>
        <p class="mt-2">{{ $announcement->content }}</p>
    </div>
@empty
    <p>No announcements yet.</p>
@endforelse
@endsection
