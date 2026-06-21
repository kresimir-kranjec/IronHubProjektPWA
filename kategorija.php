<?php
require_once 'connect.php';

$kategorija = isset($_GET['kategorija']) ? strtolower(trim($_GET['kategorija'])) : '';

prikazi_zaglavlje('Kategorija');
?>

<?php if (!dozvoljena_kategorija($kategorija)): ?>
    <section class="message-panel">
        <h1>Kategorija ne postoji</h1>
        <p>Odaberite kategoriju Trening ili Prehrana.</p>
        <a class="button-link" href="index.php">Povratak na početnu</a>
    </section>
<?php else: ?>
    <?php $clanci = dohvati_clanke_kategorije($dbc, $kategorija); ?>
    <section class="content-section">
        <div class="section-heading <?php echo $kategorija === 'training' ? 'training-heading' : 'nutrition-heading'; ?>">
            <div>
                <p class="eyebrow">IronHub kategorija</p>
                <h1><?php echo e(naziv_kategorije($kategorija)); ?></h1>
            </div>
        </div>
        <div class="article-grid">
            <?php if (count($clanci) > 0): ?>
                <?php foreach ($clanci as $clanak): ?>
                    <?php prikazi_karticu_clanka($clanak, 'h2'); ?>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="empty-state">Trenutno nema objavljenih članaka u ovoj kategoriji.</p>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>

<?php
prikazi_podnozje();
mysqli_close($dbc);
?>