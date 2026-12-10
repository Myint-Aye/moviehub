<?php
// delete_movie.php - poistaa elokuvan (osoite: delete_movie.php?id=1)

require 'db.php';
require 'check_login.php';

$id = $_GET['id'] ?? 0;

// Haetaan elokuvan kuva, jotta myös kuvatiedosto voidaan poistaa
$stmt = $pdo->prepare("SELECT poster FROM movies WHERE id = ?");
$stmt->execute([$id]);
$movie = $stmt->fetch();

if ($movie) {
    // Poistetaan rivi tietokannasta
    $stmt = $pdo->prepare("DELETE FROM movies WHERE id = ?");
    $stmt->execute([$id]);

    // Poistetaan kuvatiedosto
    if ($movie['poster'] && file_exists('images/' . $movie['poster'])) {
        unlink('images/' . $movie['poster']);
    }
}

header('Location: movies.php');
exit;
?>
