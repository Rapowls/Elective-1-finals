@extends('layouts.staff')

@section('content')
<h2 class="text-2xl font-bold mb-4">Announcements</h2>

@if(session('success'))
    <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<button class="bg-green-700 text-white px-4 py-2 rounded mb-4"
        data-bs-toggle="modal"
        data-bs-target="#addAnnouncement">
    Add Announcement
</button>

@forelse ($announcements as $announcement)
    <div class="bg-white rounded-xl shadow p-4 mb-4">
        <h4 class="font-semibold text-lg">{{ $announcement->header }}</h4>
        <p class="mt-2 text-gray-700">{{ $announcement->content }}</p>
    </div>
@empty
    <p class="text-gray-500">No announcements yet.</p>
@endforelse
@endsection
