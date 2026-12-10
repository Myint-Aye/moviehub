<?php
// register.php - luo uusi tili
require 'db.php';

// Jo kirjautunut -> siirrytään etusivulle
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$errors = [];
$username = '';

// Lomake lähetettiin
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username  = trim($_POST['username'] ?? '');
    $password  = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    // Tarkistetaan tiedot
    if (strlen($username) < 3 || strlen($username) > 50) {
        $errors[] = "Käyttäjätunnuksen pitää olla 3-50 merkkiä.";
    }

    if (strlen($password) < 6) {
        $errors[] = "Salasanan pitää olla vähintään 6 merkkiä.";
    }

    if ($password != $password2) {
        $errors[] = "Salasanat eivät ole samat.";
    }

    // Onko käyttäjätunnus jo käytössä?
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetchColumn() > 0) {
        $errors[] = "Käyttäjätunnus on jo käytössä. Valitse toinen.";
    }

    // Ei virheitä -> tallennetaan uusi käyttäjä
    if (count($errors) == 0) {
        // Salasanaa ei koskaan tallenneta selväkielisenä!
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->execute([$username, $hash]);

        // Kirjataan uusi käyttäjä heti sisään
        session_regenerate_id(true);
        $_SESSION['user_id']  = $pdo->lastInsertId();
        $_SESSION['username'] = $username;

        header('Location: index.php');
        exit;
    }
}

include 'header.php';
?>

<h1>Luo tili</h1>

<?php if (count($errors) > 0): ?>
    <div class="error-box">
        <?php foreach ($errors as $error): ?>
            <p><?php echo htmlspecialchars($error); ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post" class="form form-small">
    <label for="username">Käyttäjätunnus (3-50 merkkiä)</label>
    <input type="text" id="username" name="username" required minlength="3" maxlength="50"
           value="<?php echo htmlspecialchars($username); ?>">

    <label for="password">Salasana (vähintään 6 merkkiä)</label>
    <input type="password" id="password" name="password" required minlength="6">

    <label for="password2">Salasana uudelleen</label>
    <input type="password" id="password2" name="password2" required minlength="6">

    <button type="submit" class="btn">Luo tili</button>
</form>

<p class="muted">Onko sinulla jo tili? <a href="login.php">Kirjaudu sisään</a></p>

<?php include 'footer.php'; ?>
