# MovieHub

Elokuvatietokanta-sovellus, tehty PHP:llä ja MySQL:llä kouluprojektina.

Kuka tahansa voi selata elokuvia ja niiden tietoja (genre, vuosi, ohjaaja, arvosana 1–5). Kirjautunut käyttäjä voi lisätä, muokata ja poistaa elokuvia sekä ladata julistekuvan.

## Kuvakaappaukset

<!-- Lisää kuvat screenshots-kansioon ja korjaa tiedostonimet -->
![Etusivu](Screenshots/etusivu.png)
![Elokuvan sivu](Screenshots/elokuva.png)
![Lisää elokuva](Screenshots/lisaa.png)

## Tekniikat

- PHP ja PDO
- MySQL: kolme taulua (`genres`, `movies`, `users`), viiteavain ja JOIN-kyselyt
- Prepared statementit SQL-injektioiden estämiseen
- Salasanat tallennetaan `password_hash()`-funktiolla, tarkistus `password_verify()`
- Sessiot kirjautumiseen, `htmlspecialchars()` tulostuksessa
- Lomakkeiden tarkistus ja kuvan latauksen tarkistus (jpg/png/webp, max 2 MB)

## Asennus (XAMPP)

1. Kopioi kansio XAMPPin `htdocs`-kansioon.
2. Käynnistä Apache ja MySQL.
3. Tuo `moviehub.sql` phpMyAdminissa.
4. Avaa `http://localhost/moviehub/`.
5. Kirjaudu tunnuksella `admin` / `admin123` tai luo oma tili.


