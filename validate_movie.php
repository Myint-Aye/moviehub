<?php
// validate_movie.php - lukee ja tarkistaa elokuvalomakkeen
// Käytetään tiedostoissa add_movie.php ja edit_movie.php
// Tämän jälkeen on olemassa: $title, $genre_id, $year, $director, $rating,


$title       = trim($_POST['title'] ?? '');
$genre_id    = (int)($_POST['genre_id'] ?? 0);
$year        = trim($_POST['year'] ?? '');
$director    = trim($_POST['director'] ?? '');
$rating      = (int)($_POST['rating'] ?? 0);
$description = trim($_POST['description'] ?? '');

$errors = [];

if ($title == '') {
    $errors[] = "Kirjoita elokuvan nimi.";
}

// Tarkistetaan, että genre löytyy genres-taulusta
$stmt = $pdo->prepare("SELECT COUNT(*) FROM genres WHERE id = ?");
$stmt->execute([$genre_id]);
if ($stmt->fetchColumn() == 0) {
    $errors[] = "Valitse genre.";
}

if ($year != '' && (!ctype_digit($year) || $year < 1888 || $year > 2100)) {
    $errors[] = "Vuoden pitää olla numero, esim. 1999.";
}

if ($rating < 1 || $rating > 5) {
    $errors[] = "Arvosanan pitää olla 1-5.";
}

// Tyhjä vuosi tallennetaan tietokantaan NULL-arvona
if ($year == '') {
    $year = null;
}
?>
