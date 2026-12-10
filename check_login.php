<?php
// check_login.php - vain kirjautunut käyttäjä pääsee eteenpäin
// Käytetään lisää-, muokkaa- ja poista-sivuilla: require 'check_login.php';

if (!isset($_SESSION['user_id'])) {
    // Ei kirjautunut -> siirrytään kirjautumissivulle
    header('Location: login.php');
    exit;
}
?>
