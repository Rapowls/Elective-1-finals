@if($announcements->count() > 0)

    @foreach($announcements as $announcement)
        <div class="bg-white shadow rounded p-4 mb-4">
            <h2 class="text-xl font-bold mb-2">
                {{ $announcement->header }}
            </h2>

            <p class="text-gray-800">
                {{ $announcement->content }}
            </p>

            <small class="text-gray-500">
                Posted {{ $announcement->created_at->diffForHumans() }}
            </small>
        </div>
    @endforeach

@else
    <p class="text-gray-500">No announcements yet.</p>
@endif
