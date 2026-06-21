<?php
// Zajedničko spajanje na lokalnu MySQL bazu i pokretanje sessiona.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$server = 'localhost';
$korisnik = 'root';
$lozinka = '';
$baza = 'ironhub';

$dbc = mysqli_connect($server, $korisnik, $lozinka, $baza);

if (!$dbc) {
    die('Spajanje na bazu nije uspjelo: ' . htmlspecialchars(mysqli_connect_error(), ENT_QUOTES, 'UTF-8'));
}

mysqli_set_charset($dbc, 'utf8mb4');

function e($vrijednost)
{
    return htmlspecialchars((string) $vrijednost, ENT_QUOTES, 'UTF-8');
}

function dozvoljena_kategorija($kategorija)
{
    return in_array($kategorija, ['training', 'nutrition'], true);
}

function naziv_kategorije($kategorija)
{
    $nazivi = [
        'training' => 'Trening',
        'nutrition' => 'Prehrana',
    ];

    return $nazivi[$kategorija] ?? 'Nepoznato';
}

function aktivna_klasa($datoteka, $kategorija = '')
{
    $trenutnaDatoteka = basename($_SERVER['PHP_SELF']);
    $trenutnaKategorija = isset($_GET['kategorija']) ? strtolower(trim($_GET['kategorija'])) : '';

    if ($trenutnaDatoteka === $datoteka && ($kategorija === '' || $trenutnaKategorija === $kategorija)) {
        return ' class="active"';
    }

    return '';
}

function korisnik_prijavljen()
{
    return isset($_SESSION['user_id'], $_SESSION['username']);
}

function admin_prijavljen()
{
    return korisnik_prijavljen() && (int) ($_SESSION['level'] ?? 0) > 0;
}

function putanja_slike($nazivSlike)
{
    $nazivSlike = trim((string) $nazivSlike);

    return $nazivSlike !== '' ? 'img/' . $nazivSlike : 'img/gym-banner.jpg';
}

function dohvati_clanke_kategorije($dbc, $kategorija)
{
    // Prepared statement za javne, ne-arhivirane članke.
    $stmt = mysqli_prepare(
        $dbc,
        'SELECT a.id, a.datum, a.naslov, a.sazetak, a.slika, a.kategorija,
            (SELECT COUNT(*) FROM article_likes al WHERE al.article_id = a.id) AS broj_lajkova
         FROM articles a
         WHERE a.arhiva = 0 AND a.kategorija = ?
         ORDER BY a.id DESC'
    );
    mysqli_stmt_bind_param($stmt, 's', $kategorija);
    mysqli_stmt_execute($stmt);

    $rezultat = mysqli_stmt_get_result($stmt);
    $clanci = mysqli_fetch_all($rezultat, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);

    return $clanci;
}

function prikazi_karticu_clanka($clanak, $headingTag = 'h3')
{
    $headingTag = in_array($headingTag, ['h2', 'h3'], true) ? $headingTag : 'h3';
    ?>
    <article class="article-card">
        <a class="article-image" href="clanak.php?id=<?php echo (int) $clanak['id']; ?>">
            <img src="<?php echo e(putanja_slike($clanak['slika'])); ?>" alt="<?php echo e($clanak['naslov']); ?>">
        </a>
        <div class="article-card-body">
            <p class="article-meta"><?php echo e(naziv_kategorije($clanak['kategorija'])); ?> <span>&bull;</span> <?php echo e($clanak['datum']); ?></p>
            <<?php echo $headingTag; ?>><?php echo e($clanak['naslov']); ?></<?php echo $headingTag; ?>>
            <p><?php echo e($clanak['sazetak']); ?></p>
            <div class="card-footer">
                <a class="read-more" href="clanak.php?id=<?php echo (int) $clanak['id']; ?>">Pročitaj više</a>
                <span class="card-likes">Lajkovi: <?php echo (int) $clanak['broj_lajkova']; ?></span>
            </div>
        </div>
    </article>
    <?php
}

function spremi_sliku($datoteka, &$poruke, $obavezna = true)
{
    if (!isset($datoteka) || $datoteka['error'] === UPLOAD_ERR_NO_FILE) {
        if ($obavezna) {
            $poruke[] = 'Slika je obavezna.';
            return false;
        }

        return '';
    }

    if ($datoteka['error'] !== UPLOAD_ERR_OK) {
        $poruke[] = 'Prijenos slike nije uspio.';
        return false;
    }

    $ekstenzija = strtolower(pathinfo($datoteka['name'], PATHINFO_EXTENSION));
    $dozvoljeneEkstenzije = ['jpg', 'jpeg', 'png'];

    if (!in_array($ekstenzija, $dozvoljeneEkstenzije, true)) {
        $poruke[] = 'Dopuštene su samo slike tipa jpg, jpeg i png.';
        return false;
    }

    if (@getimagesize($datoteka['tmp_name']) === false) {
        $poruke[] = 'Prenesena datoteka nije valjana slika.';
        return false;
    }

    $bazaNaziva = pathinfo($datoteka['name'], PATHINFO_FILENAME);
    $siguranNaziv = preg_replace('/[^a-zA-Z0-9_-]/', '-', $bazaNaziva);
    $siguranNaziv = trim($siguranNaziv, '-') ?: 'clanak';
    $nazivSlike = uniqid('ironhub_', true) . '-' . $siguranNaziv . '.' . $ekstenzija;
    $direktorij = __DIR__ . DIRECTORY_SEPARATOR . 'img';

    if (!is_dir($direktorij)) {
        mkdir($direktorij, 0755, true);
    }

    if (!move_uploaded_file($datoteka['tmp_name'], $direktorij . DIRECTORY_SEPARATOR . $nazivSlike)) {
        $poruke[] = 'Spremanje slike nije uspjelo.';
        return false;
    }

    return $nazivSlike;
}

function prikazi_zaglavlje($naslov = 'IronHub')
{
    ?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($naslov); ?> | IRONHUB</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <div class="topbar">
            <div class="brand-group">
                <a class="brand" href="index.php" aria-label="IronHub početna stranica">
                    <span class="brand-mark">IH</span>
                    <span>IRONHUB</span>
                </a>
                <p class="tagline">Treniraj pametno &bull; Jedi bolje &bull; Oporavljaj se snažnije</p>
            </div>
            <nav class="main-nav" aria-label="Glavna navigacija">
                <a<?php echo aktivna_klasa('index.php'); ?> href="index.php">Početna</a>
                <a<?php echo aktivna_klasa('kategorija.php', 'training'); ?> href="kategorija.php?kategorija=training">Trening</a>
                <a<?php echo aktivna_klasa('kategorija.php', 'nutrition'); ?> href="kategorija.php?kategorija=nutrition">Prehrana</a>
                <?php if (admin_prijavljen()): ?>
                    <a<?php echo aktivna_klasa('unos.php'); ?> href="unos.php">Dodaj članak</a>
                <?php endif; ?>
                <a<?php echo aktivna_klasa('administrator.php'); ?> href="administrator.php">Administracija</a>
                <a<?php echo aktivna_klasa('registracija.php'); ?> href="registracija.php">Registracija</a>
                <span class="account-nav">
                    <?php if (korisnik_prijavljen()): ?>
                        <a class="profile-link<?php echo admin_prijavljen() ? ' admin-profile' : ''; ?>" href="<?php echo admin_prijavljen() ? 'administrator.php' : 'login.php'; ?>" title="<?php echo admin_prijavljen() ? 'Prijavljeni administrator' : 'Prijavljeni korisnik'; ?>" aria-label="<?php echo admin_prijavljen() ? 'Prijavljeni administrator' : 'Prijavljeni korisnik'; ?>">
                            <span class="profile-icon" aria-hidden="true"></span>
                        </a>
                        <a class="logout-link" href="logout.php">Odjava</a>
                    <?php else: ?>
                        <a class="profile-link" href="login.php" title="Prijava" aria-label="Prijava">
                            <span class="profile-icon" aria-hidden="true"></span>
                        </a>
                    <?php endif; ?>
                </span>
            </nav>
        </div>
    </header>
    <main class="page">
        <?php
}

function prikazi_podnozje()
{
    ?>
    </main>
    <footer class="site-footer">
        <p>Kre&scaron;imir Kranjec &bull; kkranjec1@tvz.hr &bull; JMBAG 1191255350 &bull; 2026</p>
    </footer>
</body>
</html>
    <?php
}