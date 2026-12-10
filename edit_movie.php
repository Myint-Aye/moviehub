<?php
// edit_movie.php - muokkaa elokuvaa (osoite: edit_movie.php?id=1)
require 'db.php';
require 'check_login.php';
require 'upload.php';

$id = $_GET['id'] ?? 0;

// Haetaan elokuva, jota muokataan
$stmt = $pdo->prepare("SELECT * FROM movies WHERE id = ?");
$stmt->execute([$id]);
$movie = $stmt->fetch();

if (!$movie) {
    include 'header.php';
    echo "<h1>Elokuvaa ei löytynyt</h1>";
    include 'footer.php';
    exit;
}

$genres = $pdo->query("SELECT * FROM genres ORDER BY name")->fetchAll();

// Laitetaan vanhat tiedot lomakkeeseen
$title       = $movie['title'];
$genre_id    = $movie['genre_id'];
$year        = $movie['year'];
$director    = $movie['director'] ?? '';
$rating      = $movie['rating'];
$description = $movie['description'] ?? '';
$errors = [];

// Lomake lähetettiin
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require 'validate_movie.php';

    // Yritetään ladata uusi kuva (null = uutta kuvaa ei valittu)
    $newPoster = upload_poster();
    if ($newPoster === false) {
        $errors[] = "Kuva ei kelpaa. Käytä jpg-, png- tai webp-kuvaa (max 2 MB).";
    }

    // Ei virheitä -> päivitetään tietokanta
    if (count($errors) == 0) {
        // Pidetään vanha kuva, jos uutta ei valittu
        $poster = $movie['poster'];

        if ($newPoster !== null) {
            // Poistetaan vanha kuvatiedosto ja käytetään uutta
            if ($poster && file_exists('images/' . $poster)) {
                unlink('images/' . $poster);
            }
            $poster = $newPoster;
        }

        $sql = "UPDATE movies
                SET genre_id = ?, title = ?, year = ?, director = ?, rating = ?, description = ?, poster = ?
                WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$genre_id, $title, $year, $director, $rating, $description, $poster, $id]);

        header("Location: movie.php?id=$id");
        exit;
    }

    // Virheitä -> poistetaan juuri ladattu uusi kuva
    if ($newPoster) {
        unlink('images/' . $newPoster);
    }
}

$buttonText = "Tallenna muutokset";
include 'header.php';
?>

<h1>Muokkaa: <?php echo htmlspecialchars($movie['title']); ?></h1>

<?php if ($movie['poster']): ?>
    <p class="muted">Nykyinen kuva: <?php echo htmlspecialchars($movie['poster']); ?> (valitse uusi kuva vain, jos haluat vaihtaa sen)</p>
<?php endif; ?>

<?php include 'movie_form.php'; ?>

<?php include 'footer.php'; ?>
