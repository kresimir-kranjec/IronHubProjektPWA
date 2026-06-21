<?php
require_once 'connect.php';

// Zaštita i za direktni POST zahtjev: samo admin može spremiti članak.
if (!admin_prijavljen()) {
    prikazi_zaglavlje('Pristup odbijen');
    ?>
    <section class="message-panel">
        <h1>Nemate pravo spremiti članak</h1>
        <p>Unos i objava članaka dostupni su samo administratoru.</p>
        <a class="button-link" href="index.php">Povratak na početnu</a>
    </section>
    <?php
    prikazi_podnozje();
    mysqli_close($dbc);
    exit;
}

$poruke = [];
$uspjeh = false;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $poruke[] = 'Obrazac nije ispravno poslan.';
} else {
    $naslov = trim($_POST['naslov'] ?? '');
    $sazetak = trim($_POST['sazetak'] ?? '');
    $tekst = trim($_POST['tekst'] ?? '');
    $kategorija = strtolower(trim($_POST['kategorija'] ?? ''));
    $arhiva = isset($_POST['arhiva']) ? 1 : 0;

    if ($naslov === '' || $sazetak === '' || $tekst === '') {
        $poruke[] = 'Naslov, sažetak i tekst su obavezni.';
    }

    if (!dozvoljena_kategorija($kategorija)) {
        $poruke[] = 'Odabrana kategorija nije ispravna.';
    }

    $nazivSlike = count($poruke) === 0 ? spremi_sliku($_FILES['slika'] ?? null, $poruke) : false;

    if (count($poruke) === 0) {
        $datum = date('d.m.Y.');

        // Prepared statement za siguran unos članka.
        $stmt = mysqli_prepare(
            $dbc,
            'INSERT INTO articles (datum, naslov, sazetak, tekst, slika, kategorija, arhiva) VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        mysqli_stmt_bind_param($stmt, 'ssssssi', $datum, $naslov, $sazetak, $tekst, $nazivSlike, $kategorija, $arhiva);

        if (mysqli_stmt_execute($stmt)) {
            $uspjeh = true;
            $poruke[] = 'Članak je uspješno spremljen.';
        } else {
            $poruke[] = 'Spremanje članka nije uspjelo.';
        }

        mysqli_stmt_close($stmt);
    }
}

prikazi_zaglavlje('Spremanje članka');
?>

<section class="message-panel">
    <h1><?php echo $uspjeh ? 'Članak je spremljen' : 'Spremanje nije uspjelo'; ?></h1>
    <?php foreach ($poruke as $poruka): ?>
        <p><?php echo e($poruka); ?></p>
    <?php endforeach; ?>
    <div class="message-actions">
        <a class="button-link" href="index.php">Povratak na početnu</a>
        <a class="button-link secondary" href="unos.php">Dodaj novi članak</a>
    </div>
</section>

<?php
prikazi_podnozje();
mysqli_close($dbc);
?>