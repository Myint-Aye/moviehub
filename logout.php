<?php
// logout.php - uloskirjautuminen
require 'db.php';

$_SESSION = [];      // tyhjennetään sessio
session_destroy();   // lopetetaan sessio

header('Location: index.php');
exit;
?>
