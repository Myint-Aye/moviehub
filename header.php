<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MovieHub</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
    <a href="index.php" class="logo">Movie<span>Hub</span></a>

    <nav>
        <a href="index.php">Etusivu</a>
        <a href="movies.php">Elokuvat</a>
        <a href="about.php">Tietoa</a>

        <?php if (isset($_SESSION['user_id'])): ?>
            <!-- Kirjautunut: näytetään ylläpidon linkit -->
            <a href="add_movie.php">Lisää elokuva</a>
            <a href="logout.php" class="nav-login">Kirjaudu ulos (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a>
        <?php else: ?>
            <!-- Ei kirjautunut -->
            <a href="register.php">Luo tili</a>
            <a href="login.php" class="nav-login">Kirjaudu</a>
        <?php endif; ?>
    </nav>
</header>

<main class="container">
