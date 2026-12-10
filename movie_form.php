<?php
// movie_form.php - lomake elokuvan lisäämiseen ja muokkaamiseen
// Käytetään tiedostoissa add_movie.php ja edit_movie.php
?>

<?php if (count($errors) > 0): ?>
    <div class="error-box">
        <?php foreach ($errors as $error): ?>
            <p><?php echo htmlspecialchars($error); ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- enctype tarvitaan tiedoston lataamiseen -->
<form method="post" enctype="multipart/form-data" class="form">

    <label for="title">Nimi *</label>
    <input type="text" id="title" name="title" required maxlength="100"
           value="<?php echo htmlspecialchars($title); ?>">

    <label for="genre_id">Genre *</label>
    <select id="genre_id" name="genre_id" required>
        <option value="">-- Valitse --</option>
        <?php foreach ($genres as $genre): ?>
            <option value="<?php echo $genre['id']; ?>"
                <?php if ($genre['id'] == $genre_id) echo 'selected'; ?>>
                <?php echo htmlspecialchars($genre['name']); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="year">Vuosi</label>
    <input type="number" id="year" name="year" min="1888" max="2100"
           value="<?php echo htmlspecialchars((string)$year); ?>">

    <label for="director">Ohjaaja</label>
    <input type="text" id="director" name="director" maxlength="100"
           value="<?php echo htmlspecialchars($director); ?>">

    <label for="rating">Arvosana (1-5) *</label>
    <input type="number" id="rating" name="rating" min="1" max="5" required
           value="<?php echo htmlspecialchars((string)$rating); ?>">

    <label for="description">Kuvaus</label>
    <textarea id="description" name="description" rows="5"><?php echo htmlspecialchars($description); ?></textarea>

    <label for="poster">Kuva (jpg, png tai webp, max 2 MB)</label>
    <input type="file" id="poster" name="poster" accept=".jpg,.jpeg,.png,.webp">

    <button type="submit" class="btn"><?php echo $buttonText; ?></button>
</form>
