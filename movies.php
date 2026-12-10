<?php
// movies.php - kaikki elokuvat
require 'db.php';

// Haetaan kaikki elokuvat ja niiden genrejen nimet (JOIN)
$sql = "SELECT movies.*, genres.name AS genre
        FROM movies
        JOIN genres ON movies.genre_id = genres.id
        ORDER BY movies.title";
$movies = $pdo->query($sql)->fetchAll();

include 'header.php';
?>

<h1>Elokuvat</h1>

<?php if (count($movies) == 0): ?>
    <p>Elokuvia ei ole vielä lisätty.</p>
<?php endif; ?>

<div class="movie-grid">
    <?php foreach ($movies as $movie): ?>
        <?php include 'movie_card.php'; ?>
    <?php endforeach; ?>
</div>

<?php include 'footer.php'; ?>
