@extends('layouts.app')

@section('content')

<div class="w-full flex justify-center mt-6">
    <div class="w-4/5 bg-white shadow p-8">

        <h1 class="text-2xl font-semibold mb-4">Edit About Us</h1>

        <form method="POST" action="{{ route('staff.about.update') }}">
            @csrf

            <textarea name="content"
                      rows="25"
                      class="w-full border rounded p-3 text-sm font-mono">
{{ old('content', $about->content ?? '') }}
            </textarea>

            <div class="mt-4">
                <button type="submit"
                        class="bg-green-700 text-white px-4 py-2 rounded hover:bg-green-800">
                    Save Changes
                </button>
            </div>
        </form>

    </div>
</div>

@endsection
