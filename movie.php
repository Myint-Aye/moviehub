<?php
// movie.php - yksi elokuva (osoite: movie.php?id=1)
require 'db.php';

// Luetaan id osoitteesta
$id = $_GET['id'] ?? 0;

// Haetaan tämä yksi elokuva (prepared statement = turvallinen)
$sql = "SELECT movies.*, genres.name AS genre
        FROM movies
        JOIN genres ON movies.genre_id = genres.id
        WHERE movies.id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$movie = $stmt->fetch();

include 'header.php';

// Elokuvaa ei löytynyt
if (!$movie) {
    echo "<h1>Elokuvaa ei löytynyt</h1>";
    echo '<p><a href="movies.php" class="btn">Takaisin elokuviin</a></p>';
    include 'footer.php';
    exit;
}
?>

<div class="movie-details">
    <div>
        <?php if ($movie['poster']): ?>
            <img src="images/<?php echo htmlspecialchars($movie['poster']); ?>" alt="<?php echo htmlspecialchars($movie['title']); ?>">
        <?php else: ?>
            <div class="poster-placeholder big">Ei kuvaa</div>
        <?php endif; ?>
    </div>

    <div>
        <h1><?php echo htmlspecialchars($movie['title']); ?></h1>
        <p class="stars big"><?php echo str_repeat('★', (int)$movie['rating']); ?></p>

        <table class="info-table">
            <tr><th>Vuosi</th><td><?php echo $movie['year']; ?></td></tr>
            <tr><th>Genre</th><td><?php echo htmlspecialchars($movie['genre']); ?></td></tr>
            <tr><th>Ohjaaja</th><td><?php echo htmlspecialchars($movie['director'] ?? ''); ?></td></tr>
            <tr><th>Arvosana</th><td><?php echo $movie['rating']; ?> / 5</td></tr>
        </table>

        <p><?php echo nl2br(htmlspecialchars($movie['description'] ?? '')); ?></p>

        <p>
            <a href="movies.php" class="btn btn-outline">Takaisin</a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <!-- Vain kirjautunut käyttäjä näkee nämä painikkeet -->
                <a href="edit_movie.php?id=<?php echo $movie['id']; ?>" class="btn">Muokkaa</a>
                <a href="delete_movie.php?id=<?php echo $movie['id']; ?>" class="btn btn-danger"
                   onclick="return confirm('Haluatko varmasti poistaa tämän elokuvan?');">Poista</a>
            <?php endif; ?>
        </p>
    </div>
</div>

<?php include 'footer.php'; ?>
