<?php
// upload.php - tallentaa ladatun kuvan images-kansioon
//
// Palauttaa:
//   null  = tiedostoa ei valittu
//   false = tiedosto ei kelpaa (väärä tyyppi tai liian iso)


function upload_poster() {
    // Tiedostoa ei valittu
    if (empty($_FILES['poster']['name'])) {
        return null;
    }

    // Lataus epäonnistui tai tiedosto on yli 2 MB
    if ($_FILES['poster']['error'] != 0 || $_FILES['poster']['size'] > 2 * 1024 * 1024) {
        return false;
    }

    // Sallitaan vain kuvatiedostot
    $extension = strtolower(pathinfo($_FILES['poster']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($extension, $allowed)) {
        return false;
    }

    // Tarkistetaan, että tiedosto on oikeasti kuva
    if (getimagesize($_FILES['poster']['tmp_name']) === false) {
        return false;
    }

    // Annetaan tiedostolle oma nimi, ettei se korvaa toista tiedostoa
    $newName = uniqid('poster_') . '.' . $extension;
    move_uploaded_file($_FILES['poster']['tmp_name'], 'images/' . $newName);

    return $newName;
}
?>
