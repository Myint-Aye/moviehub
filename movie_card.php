<?php
// movie_card.php - näyttää YHDEN elokuvakortin
// Käytetään foreach-silmukan sisällä. Muuttujan $movie pitää olla olemassa.
?>
<a href="movie.php?id=<?php echo $movie['id']; ?>" class="movie-card">
    <?php if ($movie['poster']): ?>
        <img src="images/<?php echo htmlspecialchars($movie['poster']); ?>" alt="<?php echo htmlspecialchars($movie['title']); ?>">
    <?php else: ?>
        <div class="poster-placeholder">Ei kuvaa</div>
    <?php endif; ?>

    <div class="movie-card-info">
        <h3><?php echo htmlspecialchars($movie['title']); ?></h3>
        <p class="muted"><?php echo $movie['year']; ?> &middot; <?php echo htmlspecialchars($movie['genre']); ?></p>
        <p class="stars"><?php echo str_repeat('★', (int)$movie['rating']); ?></p>
    </div>
</a>
