@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-indigo-700">🎬 Movie Reviews</h1>
    <a href="{{ route('movies.create') }}"
       class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
       ➕ Add New Review
    </a>
</div>

@if ($movies->isEmpty())
    <p class="text-gray-500 text-center mt-10">No reviews yet. Start by adding one!</p>
@else
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($movies as $movie)
            <div class="bg-white shadow-md rounded-xl p-5 hover:shadow-lg transition">
                <h2 class="text-xl font-semibold text-indigo-700">{{ $movie->title }}</h2>
                <p class="text-yellow-500 mt-1">
                    {{ str_repeat('⭐', $movie->rating) }}
                    <span class="text-gray-600 text-sm">({{ $movie->rating }}/5)</span>
                </p>
                <p class="text-gray-700 mt-2 line-clamp-3">{{ $movie->review }}</p>

                <div class="mt-4 flex justify-between">
                    <a href="{{ route('movies.show', $movie->id) }}"
                       class="text-indigo-600 hover:underline font-medium">View</a>
                    <a href="{{ route('movies.edit', $movie->id) }}"
                       class="text-yellow-600 hover:underline font-medium">Edit</a>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
