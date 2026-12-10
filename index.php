<?php
// index.php - etusivu
require 'db.php';

// Montako elokuvaa tietokannassa on?
$count = $pdo->query("SELECT COUNT(*) FROM movies")->fetchColumn();

// 4 uusinta elokuvaa (suurin id = uusin)
$sql = "SELECT movies.*, genres.name AS genre
        FROM movies
        JOIN genres ON movies.genre_id = genres.id
        ORDER BY movies.id DESC
        LIMIT 4";
$movies = $pdo->query($sql)->fetchAll();

include 'header.php';
?>

<section class="hero">
    <h1>Movie<span>Hub</span></h1>
    <p>Kaikki suosikkielokuvani yhdessä paikassa.</p>
    <p class="muted">Listalla on <?php echo $count; ?> elokuvaa.</p>
    <a href="movies.php" class="btn">Katso elokuvat</a>
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="add_movie.php" class="btn btn-outline">Lisää elokuva</a>
    <?php endif; ?>
</section>

<h2>Uusimmat elokuvat</h2>

<div class="movie-grid">
    <?php foreach ($movies as $movie): ?>
        <?php include 'movie_card.php'; ?>
    <?php endforeach; ?>
</div>

<?php include 'footer.php'; ?>
