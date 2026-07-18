<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Video Clone</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom scrollbar to hide it but keep functionality */
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="bg-gray-900 text-white font-sans antialiased">

    <!-- Navbar -->
    <nav class="fixed w-full z-50 bg-gray-900/90 backdrop-blur-sm border-b border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-8">
                    <a href="#" class="text-2xl font-bold text-blue-500 tracking-tighter">prime video</a>
                    <div class="hidden md:block">
                        <div class="flex items-baseline space-x-4">
                            <a href="#" class="text-white hover:text-gray-300 px-3 py-2 rounded-md text-sm font-medium">Home</a>
                            <a href="#" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Movies</a>
                            <a href="#" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium">TV Shows</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative h-[70vh] w-full bg-cover bg-center" style="background-image: url('https://via.placeholder.com/1920x1080/1f2937/ffffff?text=Featured+Movie');">
        <div class="absolute inset-0 bg-gradient-to-r from-gray-900 via-gray-900/50 to-transparent"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-transparent to-transparent"></div>

        <div class="absolute bottom-0 left-0 p-8 md:p-16 max-w-2xl">
            <h1 class="text-4xl md:text-6xl font-bold mb-4">Featured Movie</h1>
            <p class="text-lg text-gray-300 mb-6">Experience the ultimate thrill in our featured movie of the week. Watch it now on Prime Video.</p>
            <div class="flex gap-4">
                <button class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded flex items-center gap-2">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4l12 6-12 6z"></path></svg>
                    Play
                </button>
                <button class="bg-gray-700 hover:bg-gray-600 text-white font-bold py-3 px-8 rounded">
                    More Info
                </button>
            </div>
        </div>
    </div>

    <!-- Main Content (Movies) -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" id="movie-container">
        <!-- Movies will be injected here by JavaScript -->
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 py-8 border-t border-gray-800 mt-12">
        <div class="text-center text-gray-500">
            <p>&copy; 2024 Prime Video Clone. All rights reserved.</p>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>