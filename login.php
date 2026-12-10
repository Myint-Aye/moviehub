<?php
// login.php - kirjautuminen
require 'db.php';

// Jo kirjautunut -> siirrytään etusivulle
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$username = '';

// Lomake lähetettiin
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Haetaan käyttäjä käyttäjätunnuksella
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // Tarkistetaan salasana tallennettua hashia vasten
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);           // uusi session id (turvallisempi)
        $_SESSION['user_id']  = $user['id'];   // muistetaan käyttäjä
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;
    } else {
        $error = "Väärä käyttäjätunnus tai salasana.";
    }
}

include 'header.php';
?>

<h1>Kirjaudu sisään</h1>

<?php if ($error): ?>
    <div class="error-box"><p><?php echo $error; ?></p></div>
<?php endif; ?>

<form method="post" class="form form-small">
    <label for="username">Käyttäjätunnus</label>
    <input type="text" id="username" name="username" required
           value="<?php echo htmlspecialchars($username); ?>">

    <label for="password">Salasana</label>
    <input type="password" id="password" name="password" required>

    <button type="submit" class="btn">Kirjaudu</button>
</form>

<p class="muted">Eikö sinulla ole tiliä? <a href="register.php">Luo tili</a></p>

<?php include 'footer.php'; ?>
