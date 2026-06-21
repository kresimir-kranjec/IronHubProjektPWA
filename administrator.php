<?php
session_start();
require_once 'connect.php';

$poruke = [];
$uspjeh = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $akcija = $_POST['akcija'] ?? '';

    if ($akcija === 'login') {
        $korisnickoIme = trim($_POST['korisnicko_ime'] ?? '');
        $lozinka = $_POST['lozinka'] ?? '';

        if ($korisnickoIme === '' || $lozinka === '') {
            $poruke[] = 'Unesite korisničko ime i lozinku.';
        } else {
            // Prepared statement i password_verify() za sigurnu admin prijavu.
            $stmt = mysqli_prepare(
                $dbc,
                'SELECT id, korisnicko_ime, lozinka, razina FROM users WHERE korisnicko_ime = ? LIMIT 1'
            );
            mysqli_stmt_bind_param($stmt, 's', $korisnickoIme);
            mysqli_stmt_execute($stmt);
            $rezultat = mysqli_stmt_get_result($stmt);
            $korisnik = mysqli_fetch_assoc($rezultat);
            mysqli_stmt_close($stmt);

            if ($korisnik && password_verify($lozinka, $korisnik['lozinka'])) {
                if ((int) $korisnik['razina'] > 0) {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = (int) $korisnik['id'];
                    $_SESSION['username'] = $korisnik['korisnicko_ime'];
                    $_SESSION['level'] = (int) $korisnik['razina'];

                    header('Location: administrator.php');
                    exit;
                }

                $poruke[] = 'Nemate dovoljna prava za pristup ovoj stranici.';
            } else {
                $poruke[] = 'Prvo se morate registrirati.';
            }
        }
    }

    if (admin_prijavljen() && $akcija === 'update') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);
        $naslov = trim($_POST['naslov'] ?? '');
        $sazetak = trim($_POST['sazetak'] ?? '');
        $tekst = trim($_POST['tekst'] ?? '');
        $kategorija = strtolower(trim($_POST['kategorija'] ?? ''));
        $arhiva = isset($_POST['arhiva']) ? 1 : 0;

        if ($id === false || $id === null) {
            $poruke[] = 'Neispravan ID članka.';
        } elseif ($naslov === '' || $sazetak === '' || $tekst === '') {
            $poruke[] = 'Naslov, sažetak i tekst su obavezni.';
        } elseif (!dozvoljena_kategorija($kategorija)) {
            $poruke[] = 'Odabrana kategorija nije ispravna.';
        } else {
            $novaSlika = spremi_sliku($_FILES['slika'] ?? null, $poruke, false);

            if ($novaSlika === false) {
                $stmt = null;
            } elseif ($novaSlika !== '') {
                $stmt = mysqli_prepare(
                    $dbc,
                    'UPDATE articles SET naslov = ?, sazetak = ?, tekst = ?, slika = ?, kategorija = ?, arhiva = ? WHERE id = ?'
                );
                mysqli_stmt_bind_param($stmt, 'sssssii', $naslov, $sazetak, $tekst, $novaSlika, $kategorija, $arhiva, $id);
            } else {
                $stmt = mysqli_prepare(
                    $dbc,
                    'UPDATE articles SET naslov = ?, sazetak = ?, tekst = ?, kategorija = ?, arhiva = ? WHERE id = ?'
                );
                mysqli_stmt_bind_param($stmt, 'ssssii', $naslov, $sazetak, $tekst, $kategorija, $arhiva, $id);
            }

            if ($stmt) {
                if (mysqli_stmt_execute($stmt)) {
                    $uspjeh = true;
                    $poruke[] = 'Članak je ažuriran.';
                } else {
                    $poruke[] = 'Ažuriranje članka nije uspjelo.';
                }

                mysqli_stmt_close($stmt);
            }
        }
    }

    if (admin_prijavljen() && $akcija === 'delete') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);

        if ($id === false || $id === null) {
            $poruke[] = 'Neispravan ID članka.';
        } else {
            // Prepared statement za DELETE akciju.
            $stmt = mysqli_prepare($dbc, 'DELETE FROM articles WHERE id = ?');
            mysqli_stmt_bind_param($stmt, 'i', $id);

            if (mysqli_stmt_execute($stmt)) {
                $uspjeh = true;
                $poruke[] = 'Članak je obrisan.';
            } else {
                $poruke[] = 'Brisanje članka nije uspjelo.';
            }

            mysqli_stmt_close($stmt);
        }
    }
}

prikazi_zaglavlje('Administracija');
?>

<?php if (!admin_prijavljen()): ?>
    <section class="form-layout">
        <div class="form-intro">
            <p class="eyebrow">Zaštićeni dio</p>
            <h1>Prijava administratora</h1>
            <p>Administratori mogu uređivati, arhivirati i brisati IronHub članke.</p>
        </div>

        <div>
            <?php if (count($poruke) > 0): ?>
                <div class="notice error">
                    <?php foreach ($poruke as $poruka): ?>
                        <p><?php echo e($poruka); ?></p>
                    <?php endforeach; ?>
                    <p><a href="registracija.php">Izradi standardni korisnički račun</a></p>
                </div>
            <?php endif; ?>

            <form class="styled-form" method="POST" action="administrator.php">
                <input type="hidden" name="akcija" value="login">

                <label for="korisnicko_ime">Korisničko ime</label>
                <input type="text" id="korisnicko_ime" name="korisnicko_ime" required>

                <label for="lozinka">Lozinka</label>
                <input type="password" id="lozinka" name="lozinka" required>

                <button type="submit">Prijava</button>
            </form>
        </div>
    </section>
<?php else: ?>
    <?php
    // Prepared statement za dohvat svih članaka, uključujući arhivirane.
    $stmt = mysqli_prepare(
        $dbc,
        'SELECT id, datum, naslov, sazetak, tekst, slika, kategorija, arhiva FROM articles ORDER BY id DESC'
    );
    mysqli_stmt_execute($stmt);
    $rezultat = mysqli_stmt_get_result($stmt);
    $clanci = mysqli_fetch_all($rezultat, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
    ?>

    <section class="admin-header">
        <div>
            <p class="eyebrow">Administratorska ploča</p>
            <h1>Upravljanje člancima</h1>
            <p>Prijavljeni ste kao <?php echo e($_SESSION['username']); ?>.</p>
        </div>
        <a class="button-link secondary" href="logout.php">Odjava</a>
    </section>

    <?php if (count($poruke) > 0): ?>
        <div class="<?php echo $uspjeh ? 'notice success' : 'notice error'; ?>">
            <?php foreach ($poruke as $poruka): ?>
                <p><?php echo e($poruka); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <section class="admin-list">
        <?php if (count($clanci) === 0): ?>
            <p class="empty-state">Nema pronađenih članaka.</p>
        <?php endif; ?>

        <?php foreach ($clanci as $clanak): ?>
            <article class="admin-item">
                <div class="admin-item-title">
                    <div>
                        <p class="article-meta">ID <?php echo (int) $clanak['id']; ?> <span>&bull;</span> <?php echo e($clanak['datum']); ?></p>
                        <h2><?php echo e($clanak['naslov']); ?></h2>
                    </div>
                    <span class="status-pill <?php echo (int) $clanak['arhiva'] === 1 ? 'archived' : 'published'; ?>">
                        <?php echo (int) $clanak['arhiva'] === 1 ? 'Arhivirano' : 'Objavljeno'; ?>
                    </span>
                </div>

                <form class="admin-form" method="POST" action="administrator.php" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo (int) $clanak['id']; ?>">

                    <label for="naslov-<?php echo (int) $clanak['id']; ?>">Naslov</label>
                    <input type="text" id="naslov-<?php echo (int) $clanak['id']; ?>" name="naslov" maxlength="255" value="<?php echo e($clanak['naslov']); ?>" required>

                    <label for="sazetak-<?php echo (int) $clanak['id']; ?>">Sažetak</label>
                    <textarea id="sazetak-<?php echo (int) $clanak['id']; ?>" name="sazetak" rows="3" required><?php echo e($clanak['sazetak']); ?></textarea>

                    <label for="tekst-<?php echo (int) $clanak['id']; ?>">Cijeli tekst</label>
                    <textarea id="tekst-<?php echo (int) $clanak['id']; ?>" name="tekst" rows="6" required><?php echo e($clanak['tekst']); ?></textarea>

                    <div class="admin-image-row">
                        <img src="<?php echo e(putanja_slike($clanak['slika'])); ?>" alt="<?php echo e($clanak['naslov']); ?>">
                        <div>
                            <label for="slika-<?php echo (int) $clanak['id']; ?>">Zamijeni sliku (opcionalno)</label>
                            <input type="file" id="slika-<?php echo (int) $clanak['id']; ?>" name="slika" accept=".jpg,.jpeg,.png">
                        </div>
                    </div>

                    <div class="admin-options">
                        <div>
                            <label for="kategorija-<?php echo (int) $clanak['id']; ?>">Kategorija</label>
                            <select id="kategorija-<?php echo (int) $clanak['id']; ?>" name="kategorija">
                                <option value="training" <?php echo $clanak['kategorija'] === 'training' ? 'selected' : ''; ?>>Trening</option>
                                <option value="nutrition" <?php echo $clanak['kategorija'] === 'nutrition' ? 'selected' : ''; ?>>Prehrana</option>
                            </select>
                        </div>

                        <label class="checkbox-label" for="arhiva-<?php echo (int) $clanak['id']; ?>">
                            <input type="checkbox" id="arhiva-<?php echo (int) $clanak['id']; ?>" name="arhiva" value="1" <?php echo (int) $clanak['arhiva'] === 1 ? 'checked' : ''; ?>>
                            Arhiviraj članak
                        </label>
                    </div>

                    <div class="admin-actions">
                        <button type="submit" name="akcija" value="update">Spremi promjene</button>
                        <button class="danger-button" type="submit" name="akcija" value="delete" onclick="return confirm('Želite li obrisati ovaj članak?');">Obriši</button>
                    </div>
                </form>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<?php
prikazi_podnozje();
mysqli_close($dbc);
?>