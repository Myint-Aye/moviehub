<?php
// add_movie.php - lisää uusi elokuva (vain kirjautuneille)
require 'db.php';
require 'check_login.php';
require 'upload.php';

// Genret pudotusvalikkoa varten
$genres = $pdo->query("SELECT * FROM genres ORDER BY name")->fetchAll();

// Lomakkeen tyhjät aloitusarvot
$title = $director = $description = '';
$genre_id = 0;
$year = '';
$rating = '';
$errors = [];

// Lomake lähetettiin
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require 'validate_movie.php';

    $poster = upload_poster();
    if ($poster === false) {
        $errors[] = "Kuva ei kelpaa. Käytä jpg-, png- tai webp-kuvaa (max 2 MB).";
    }

    // Ei virheitä -> tallennetaan tietokantaan
    if (count($errors) == 0) {
        $sql = "INSERT INTO movies (genre_id, title, year, director, rating, description, poster)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$genre_id, $title, $year, $director, $rating, $description, $poster]);

        // Siirrytään uuden elokuvan sivulle
        $newId = $pdo->lastInsertId();
        header("Location: movie.php?id=$newId");
        exit;
    }

    // Virheitä -> poistetaan juuri ladattu kuva
    if ($poster) {
        unlink('images/' . $poster);
    }
}

$buttonText = "Lisää elokuva";
include 'header.php';
?>

<h1>Lisää elokuva</h1>

<?php include 'movie_form.php'; ?>

<?php include 'footer.php'; ?>
