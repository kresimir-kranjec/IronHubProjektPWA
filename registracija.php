<?php
require_once 'connect.php';

$poruke = [];
$uspjeh = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ime = trim($_POST['ime'] ?? '');
    $prezime = trim($_POST['prezime'] ?? '');
    $korisnickoIme = trim($_POST['korisnicko_ime'] ?? '');
    $lozinka = $_POST['lozinka'] ?? '';
    $ponoviLozinku = $_POST['ponovi_lozinku'] ?? '';

    if ($ime === '' || $prezime === '' || $korisnickoIme === '' || $lozinka === '' || $ponoviLozinku === '') {
        $poruke[] = 'Sva polja su obavezna.';
    }

    if ($lozinka !== $ponoviLozinku) {
        $poruke[] = 'Lozinke se ne podudaraju.';
    }

    if (strlen($lozinka) > 0 && strlen($lozinka) < 6) {
        $poruke[] = 'Lozinka mora sadržavati najmanje 6 znakova.';
    }

    if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $korisnickoIme)) {
        $poruke[] = 'Korisničko ime smije sadržavati samo slova, brojeve i donju crticu.';
    }

    if (count($poruke) === 0) {
        // Prepared statement za provjeru jedinstvenog korisničkog imena.
        $stmt = mysqli_prepare($dbc, 'SELECT id FROM users WHERE korisnicko_ime = ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 's', $korisnickoIme);
        mysqli_stmt_execute($stmt);
        $rezultat = mysqli_stmt_get_result($stmt);
        $postojeciKorisnik = mysqli_fetch_assoc($rezultat);
        mysqli_stmt_close($stmt);

        if ($postojeciKorisnik) {
            $poruke[] = 'Korisničko ime već postoji.';
        }
    }

    if (count($poruke) === 0) {
        // Lozinka se sprema kao sigurni password_hash, a novi korisnik ima razinu 0.
        $hashLozinke = password_hash($lozinka, PASSWORD_DEFAULT);
        $razina = 0;

        $stmt = mysqli_prepare(
            $dbc,
            'INSERT INTO users (ime, prezime, korisnicko_ime, lozinka, razina) VALUES (?, ?, ?, ?, ?)'
        );
        mysqli_stmt_bind_param($stmt, 'ssssi', $ime, $prezime, $korisnickoIme, $hashLozinke, $razina);

        if (mysqli_stmt_execute($stmt)) {
            $uspjeh = true;
            $poruke[] = 'Registracija je uspješna. Sada se možete prijaviti i lajkati članke.';
        } else {
            $poruke[] = 'Registracija nije uspjela.';
        }

        mysqli_stmt_close($stmt);
    }
}

prikazi_zaglavlje('Registracija');
?>

<section class="form-layout">
    <div class="form-intro">
        <p class="eyebrow">IronHub račun</p>
        <h1>Registracija</h1>
        <p>Izradite IronHub račun kako biste mogli lajkati članke. Administratorske ovlasti dodjeljuju se zasebno.</p>
    </div>

    <div>
        <?php if (count($poruke) > 0): ?>
            <div class="<?php echo $uspjeh ? 'notice success' : 'notice error'; ?>">
                <?php foreach ($poruke as $poruka): ?>
                    <p><?php echo e($poruka); ?></p>
                <?php endforeach; ?>
                <?php if ($uspjeh): ?>
                    <p><a href="login.php">Prijavite se na svoj račun</a></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if (!$uspjeh): ?>
            <form class="styled-form" method="POST" action="registracija.php">
                <label for="ime">Ime</label>
                <input type="text" id="ime" name="ime" maxlength="50" value="<?php echo e($_POST['ime'] ?? ''); ?>" required>

                <label for="prezime">Prezime</label>
                <input type="text" id="prezime" name="prezime" maxlength="50" value="<?php echo e($_POST['prezime'] ?? ''); ?>" required>

                <label for="korisnicko_ime">Korisničko ime</label>
                <input type="text" id="korisnicko_ime" name="korisnicko_ime" maxlength="50" value="<?php echo e($_POST['korisnicko_ime'] ?? ''); ?>" required>

                <label for="lozinka">Lozinka</label>
                <input type="password" id="lozinka" name="lozinka" required>

                <label for="ponovi_lozinku">Ponovi lozinku</label>
                <input type="password" id="ponovi_lozinku" name="ponovi_lozinku" required>

                <button type="submit">Izradi račun</button>
            </form>
        <?php endif; ?>
    </div>
</section>

<?php
prikazi_podnozje();
mysqli_close($dbc);
?>