<?php
header('Content-Type: application/json');
require 'db.php';

try {
    $stmt = $db->query("SELECT * FROM movies");
    $movies = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Group movies by category
    $categorizedMovies = [];
    foreach ($movies as $movie) {
        $category = $movie['category'];
        if (!isset($categorizedMovies[$category])) {
            $categorizedMovies[$category] = [];
        }
        $categorizedMovies[$category][] = $movie;
    }

    echo json_encode($categorizedMovies);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>