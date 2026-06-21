<?php
require_once 'connect.php';

// Samo administrator smije otvoriti obrazac za unos članka.
if (!admin_prijavljen()) {
    prikazi_zaglavlje('Pristup odbijen');
    ?>
    <section class="message-panel">
        <h1>Pristup je dozvoljen samo administratoru</h1>
        <p>Registrirani korisnici mogu čitati i lajkati članke, ali ne mogu objavljivati sadržaj.</p>
        <a class="button-link" href="index.php">Povratak na početnu</a>
    </section>
    <?php
    prikazi_podnozje();
    mysqli_close($dbc);
    exit;
}

prikazi_zaglavlje('Dodaj članak');
?>

<section class="form-layout">
    <div class="form-intro">
        <p class="eyebrow">Administracija</p>
        <h1>Dodaj članak</h1>
        <p>Ovaj obrazac dostupan je samo administratoru IronHub portala.</p>
    </div>

    <form class="styled-form" method="POST" action="skripta.php" enctype="multipart/form-data">
        <label for="naslov">Naslov</label>
        <input type="text" id="naslov" name="naslov" maxlength="255" required>

        <label for="sazetak">Sažetak</label>
        <textarea id="sazetak" name="sazetak" rows="4" required></textarea>

        <label for="tekst">Cijeli tekst</label>
        <textarea id="tekst" name="tekst" rows="9" required></textarea>

        <label for="kategorija">Kategorija</label>
        <select id="kategorija" name="kategorija" required>
            <option value="training">Trening</option>
            <option value="nutrition">Prehrana</option>
        </select>

        <label for="slika">Slika</label>
        <input type="file" id="slika" name="slika" accept=".jpg,.jpeg,.png" required>

        <label class="checkbox-label" for="arhiva">
            <input type="checkbox" id="arhiva" name="arhiva" value="1">
            Arhiviraj / sakrij članak
        </label>

        <button type="submit">Spremi članak</button>
    </form>
</section>

<?php
prikazi_podnozje();
mysqli_close($dbc);
?>