<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🎬 Movie Reviews</title>
    @vite('resources/css/app.css') <!-- Tailwind CSS -->
</head>
<body class="bg-gray-100 text-gray-800">

    <!-- Navigation Bar -->
    <nav class="bg-indigo-600 text-white p-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('movies.index') }}" class="text-xl font-semibold">🎞️ Fortes Movie Reviews</a>
            <div class="space-x-4">
                <a href="{{ route('movies.index') }}" class="hover:underline">Home</a>
                <a href="{{ route('movies.create') }}" class="hover:underline">Add Review</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto p-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-indigo-700 text-white text-center py-4 mt-10">
        <p>© {{ date('Y') }} Fortes Movie Review App | Laravel + Tailwind</p>
    </footer>

</body>
</html>

