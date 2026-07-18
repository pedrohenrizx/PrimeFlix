document.addEventListener('DOMContentLoaded', () => {
    fetchMovies();
});

async function fetchMovies() {
    try {
        const response = await fetch('api.php');
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        const categories = await response.json();
        renderMovies(categories);
    } catch (error) {
        console.error('Error fetching movies:', error);
        document.getElementById('movie-container').innerHTML = '<p class="text-red-500">Failed to load movies. Please try again later.</p>';
    }
}

function renderMovies(categories) {
    const container = document.getElementById('movie-container');
    container.innerHTML = ''; // Clear loading state or previous content

    for (const [categoryName, movies] of Object.entries(categories)) {
        // Create category section
        const section = document.createElement('section');
        section.className = 'mb-8';

        // Add category title
        const title = document.createElement('h2');
        title.className = 'text-2xl font-semibold mb-4 flex items-center gap-2';
        title.innerHTML = `<span class="text-blue-500">Prime</span> ${categoryName}`;
        section.appendChild(title);

        // Create horizontal scroll container for movies
        const rowContainer = document.createElement('div');
        rowContainer.className = 'flex overflow-x-auto gap-4 pb-4 hide-scrollbar snap-x';

        movies.forEach(movie => {
            const movieCard = document.createElement('div');
            // Fixed width for cards, snapping for smooth scroll
            movieCard.className = 'flex-none w-48 md:w-64 snap-start relative group cursor-pointer transition-transform duration-300 hover:scale-105';

            movieCard.innerHTML = `
                <img src="${movie.image_url}" alt="${movie.title}" class="w-full h-auto rounded-md shadow-lg object-cover aspect-[2/3]">
                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-70 transition-all duration-300 rounded-md flex flex-col justify-end p-4 opacity-0 group-hover:opacity-100">
                    <h3 class="text-lg font-bold text-white mb-1">${movie.title}</h3>
                    <p class="text-sm text-gray-300 line-clamp-2">${movie.description}</p>
                    <button class="mt-3 bg-blue-600 text-white rounded-full p-2 w-10 h-10 flex items-center justify-center hover:bg-blue-500">
                        <svg class="w-5 h-5 ml-1" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4l12 6-12 6z"></path></svg>
                    </button>
                </div>
            `;

            rowContainer.appendChild(movieCard);
        });

        section.appendChild(rowContainer);
        container.appendChild(section);
    }
}