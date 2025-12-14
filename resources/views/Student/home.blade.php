@extends('layouts.student')

@section('content')
<h2 class="text-2xl font-bold mb-4">Announcements</h2>

@forelse ($announcements as $announcement)
    <div class="bg-white rounded-xl shadow p-4 mb-4">
        <h4 class="font-semibold text-lg">{{ $announcement->header }}</h4>
        <p class="mt-2 text-gray-700">{{ $announcement->content }}</p>
        <p class="text-xs text-gray-400 mt-2">
            Posted {{ $announcement->created_at->diffForHumans() }}
        </p>
    </div>
@empty
    <p class="text-gray-500">No announcements yet.</p>
@endforelse
@endsection
