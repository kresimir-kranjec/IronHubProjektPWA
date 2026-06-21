<?php
require_once 'connect.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

prikazi_zaglavlje('Članak');
?>

<?php if ($id === false || $id === null): ?>
    <section class="message-panel">
        <h1>Neispravan ID članka</h1>
        <p>Provjerite poveznicu i pokušajte ponovno.</p>
        <a class="button-link" href="index.php">Povratak na početnu</a>
    </section>
<?php else: ?>
    <?php
    // Prepared statement za dohvat jednog javnog članka.
    $stmt = mysqli_prepare(
        $dbc,
        'SELECT id, datum, naslov, sazetak, tekst, slika, kategorija
         FROM articles
         WHERE id = ? AND arhiva = 0
         LIMIT 1'
    );
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $rezultat = mysqli_stmt_get_result($stmt);
    $clanak = mysqli_fetch_assoc($rezultat);
    mysqli_stmt_close($stmt);

    $brojLajkova = 0;
    $korisnikJeLajkao = false;

    if ($clanak) {
        $stmt = mysqli_prepare($dbc, 'SELECT COUNT(*) AS broj FROM article_likes WHERE article_id = ?');
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $rezultat = mysqli_stmt_get_result($stmt);
        $brojLajkova = (int) (mysqli_fetch_assoc($rezultat)['broj'] ?? 0);
        mysqli_stmt_close($stmt);
    }

    if ($clanak && korisnik_prijavljen()) {
        $korisnikId = (int) $_SESSION['user_id'];
        $stmt = mysqli_prepare($dbc, 'SELECT article_id FROM article_likes WHERE article_id = ? AND user_id = ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 'ii', $id, $korisnikId);
        mysqli_stmt_execute($stmt);
        $rezultat = mysqli_stmt_get_result($stmt);
        $korisnikJeLajkao = (bool) mysqli_fetch_assoc($rezultat);
        mysqli_stmt_close($stmt);
    }
    ?>

    <?php if (!$clanak): ?>
        <section class="message-panel">
            <h1>Članak nije pronađen</h1>
            <p>Traženi članak ne postoji ili je arhiviran.</p>
            <a class="button-link" href="index.php">Povratak na početnu</a>
        </section>
    <?php else: ?>
        <article class="article-view">
            <img src="<?php echo e(putanja_slike($clanak['slika'])); ?>" alt="<?php echo e($clanak['naslov']); ?>">
            <div class="article-content">
                <p class="article-meta"><?php echo e(naziv_kategorije($clanak['kategorija'])); ?> <span>&bull;</span> <?php echo e($clanak['datum']); ?></p>
                <h1><?php echo e($clanak['naslov']); ?></h1>
                <p class="lead"><?php echo e($clanak['sazetak']); ?></p>
                <div class="article-text"><?php echo nl2br(e(str_replace('\n', PHP_EOL, $clanak['tekst']))); ?></div>

                <div class="like-panel">
                    <div>
                        <p class="like-count">Broj lajkova: <?php echo $brojLajkova; ?></p>
                        <p class="like-caption">Označite članak ako vam je koristan.</p>
                    </div>
                    <?php if (korisnik_prijavljen()): ?>
                        <form method="POST" action="like.php">
                            <input type="hidden" name="id" value="<?php echo (int) $clanak['id']; ?>">
                            <button class="like-button<?php echo $korisnikJeLajkao ? ' is-liked' : ''; ?>" type="submit">
                                <?php echo $korisnikJeLajkao ? 'Ukloni lajk' : 'Sviđa mi se'; ?>
                            </button>
                        </form>
                    <?php else: ?>
                        <a class="like-login" href="login.php">Prijavite se za lajk</a>
                    <?php endif; ?>
                </div>
            </div>
        </article>
    <?php endif; ?>
<?php endif; ?>

<?php
prikazi_podnozje();
mysqli_close($dbc);
?>