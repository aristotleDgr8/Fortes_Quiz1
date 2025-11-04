@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white shadow-lg rounded-xl p-6">
    <h2 class="text-2xl font-bold text-indigo-700 mb-4">➕ Add a New Movie Review</h2>

    <form action="{{ route('movies.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-gray-700 font-medium mb-1">Movie Title</label>
            <input type="text" name="title" required
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <div>
            <label class="block text-gray-700 font-medium mb-1">Rating (1–5)</label>
            <input type="number" name="rating" min="1" max="5" required
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <div>
            <label class="block text-gray-700 font-medium mb-1">Review</label>
            <textarea name="review" rows="4" required
                      class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"></textarea>
        </div>

        <div class="flex justify-between mt-4">
            <a href="{{ route('movies.index') }}"
               class="bg-gray-300 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-400 transition">Cancel</a>
            <button type="submit"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                Save Review
            </button>
        </div>
    </form>
</div>
@endsection
