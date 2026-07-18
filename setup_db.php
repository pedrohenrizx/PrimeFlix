<?php
require 'db.php';

try {
    // Create the movies table
    $db->exec("CREATE TABLE IF NOT EXISTS movies (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        description TEXT,
        image_url TEXT,
        category TEXT
    )");

    // Clear existing data
    $db->exec("DELETE FROM movies");

    // Insert mock data
    $movies = [
        ['The Boys', 'Superheroes abusing their powers.', 'https://via.placeholder.com/300x450?text=The+Boys', 'Action'],
        ['Reacher', 'Jack Reacher solves crimes.', 'https://via.placeholder.com/300x450?text=Reacher', 'Action'],
        ['Invincible', 'A teenager discovers his superhero heritage.', 'https://via.placeholder.com/300x450?text=Invincible', 'Animation'],
        ['The Marvelous Mrs. Maisel', 'A housewife becomes a stand-up comedian.', 'https://via.placeholder.com/300x450?text=Mrs+Maisel', 'Comedy'],
        ['Fallout', 'Life in the wasteland after a nuclear apocalypse.', 'https://via.placeholder.com/300x450?text=Fallout', 'Sci-Fi'],
        ['The Expanse', 'Political thriller in space.', 'https://via.placeholder.com/300x450?text=The+Expanse', 'Sci-Fi']
    ];

    $stmt = $db->prepare("INSERT INTO movies (title, description, image_url, category) VALUES (?, ?, ?, ?)");
    foreach ($movies as $movie) {
        $stmt->execute($movie);
    }

    echo "Database setup completed successfully.\n";
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
}
?>