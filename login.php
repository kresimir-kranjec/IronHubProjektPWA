<?php
require_once 'connect.php';

$poruke = [];
$uspjeh = false;

if (!korisnik_prijavljen() && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $korisnickoIme = trim($_POST['korisnicko_ime'] ?? '');
    $lozinka = $_POST['lozinka'] ?? '';

    if ($korisnickoIme === '' || $lozinka === '') {
        $poruke[] = 'Unesite korisničko ime i lozinku.';
    } else {
        // Prepared statement i password_verify() za sigurnu prijavu korisnika.
        $stmt = mysqli_prepare(
            $dbc,
            'SELECT id, ime, korisnicko_ime, lozinka, razina FROM users WHERE korisnicko_ime = ? LIMIT 1'
        );
        mysqli_stmt_bind_param($stmt, 's', $korisnickoIme);
        mysqli_stmt_execute($stmt);
        $rezultat = mysqli_stmt_get_result($stmt);
        $korisnik = mysqli_fetch_assoc($rezultat);
        mysqli_stmt_close($stmt);

        if ($korisnik && password_verify($lozinka, $korisnik['lozinka'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $korisnik['id'];
            $_SESSION['username'] = $korisnik['korisnicko_ime'];
            $_SESSION['level'] = (int) $korisnik['razina'];
            $uspjeh = true;
        } else {
            $poruke[] = 'Korisničko ime ili lozinka nisu ispravni.';
        }
    }
}

prikazi_zaglavlje('Prijava');
?>

<section class="form-layout">
    <div class="form-intro">
        <p class="eyebrow">IronHub račun</p>
        <h1><?php echo korisnik_prijavljen() ? 'Vaš račun' : 'Prijava'; ?></h1>
        <p><?php echo korisnik_prijavljen() ? 'Prijavljeni korisnici mogu označiti članke koji im se sviđaju.' : 'Prijavite se kako biste mogli označavati IronHub članke lajkom.'; ?></p>
    </div>

    <div>
        <?php if ($uspjeh): ?>
            <div class="notice success">
                <p>Prijava je uspješna. Sada možete lajkati članke.</p>
                <p><a href="index.php">Povratak na početnu</a></p>
            </div>
        <?php elseif (korisnik_prijavljen()): ?>
            <div class="notice success">
                <p>Prijavljeni ste kao <?php echo e($_SESSION['username']); ?>.</p>
                <?php if (admin_prijavljen()): ?>
                    <p><a href="administrator.php">Otvori administraciju</a></p>
                <?php else: ?>
                    <p><a href="index.php">Pogledaj članke</a></p>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <?php if (count($poruke) > 0): ?>
                <div class="notice error">
                    <?php foreach ($poruke as $poruka): ?>
                        <p><?php echo e($poruka); ?></p>
                    <?php endforeach; ?>
                    <p><a href="registracija.php">Izradi korisnički račun</a></p>
                </div>
            <?php endif; ?>

            <form class="styled-form" method="POST" action="login.php">
                <label for="korisnicko_ime">Korisničko ime</label>
                <input type="text" id="korisnicko_ime" name="korisnicko_ime" required autofocus>

                <label for="lozinka">Lozinka</label>
                <input type="password" id="lozinka" name="lozinka" required>

                <button type="submit">Prijavi se</button>
                <p class="form-help">Nemate račun? <a href="registracija.php">Registrirajte se</a>.</p>
            </form>
        <?php endif; ?>
    </div>
</section>

<?php
prikazi_podnozje();
mysqli_close($dbc);
?>