<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $movie->title }} - Review</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 py-10">
    <div class="max-w-5xl mx-auto bg-white shadow-lg rounded-xl p-8">
        <!-- Movie Title -->
        <h1 class="text-3xl font-bold text-center mb-4">{{ strtoupper($movie->title) }}</h1>

        <!-- Star Rating -->
        <div class="flex justify-center mb-6">
            @for ($i = 1; $i <= 5; $i++)
                @if ($i <= $movie->rating)
                    <svg class="w-8 h-8 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.49 6.91l6.566-.955L10 0l2.944 5.955 6.566.955-4.755 4.635 1.123 6.545z"/></svg>
                @else
                    <svg class="w-8 h-8 text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.49 6.91l6.566-.955L10 0l2.944 5.955 6.566.955-4.755 4.635 1.123 6.545z"/></svg>
                @endif
            @endfor
        </div>

        <div class="grid md:grid-cols-2 gap-8">
            <!-- Movie Poster -->
            <div class="flex justify-center">
                <img src="{{ $movie->poster_url ?? 'https://ph.pinterest.com/pin/202802789462305322/' }}" alt="{{ $movie->title }}" class="rounded-lg shadow-md">
            </div>

            <!-- Reviews / Quotes -->
            <div class="space-y-4 text-gray-700">
                <p class="italic border-l-4 border-red-600 pl-4">
                    "{{ $movie->review }}"
                </p>

                <p class="text-sm text-gray-500">Reviewed on: {{ $movie->created_at->format('F d, Y') }}</p>

                <div class="flex gap-2 mt-4">
                    <a href="{{ route('movies.edit', $movie->id) }}" class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">Edit</a>
                    <form action="{{ route('movies.destroy', $movie->id) }}" method="POST" onsubmit="return confirm('Delete this review?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">Delete</button>
                    </form>
                    <a href="{{ route('movies.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Back</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
