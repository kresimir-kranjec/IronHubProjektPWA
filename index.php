<?php
require_once 'connect.php';

$trainingClanci = dohvati_clanke_kategorije($dbc, 'training');
$nutritionClanci = dohvati_clanke_kategorije($dbc, 'nutrition');

prikazi_zaglavlje('Početna');
?>

<section class="hero">
    <img class="hero-image" src="img/gym-banner.jpg" alt="Moderna teretana za trening snage">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <p class="eyebrow">Fitness magazin</p>
        <h1>IRONHUB</h1>
        <p>Treniraj pametno &bull; Jedi bolje &bull; Oporavljaj se snažnije</p>
    </div>
</section>

<section class="content-section">
    <div class="section-heading training-heading">
        <div>
            <p class="eyebrow">Izgradi snagu</p>
            <h2>Trening</h2>
        </div>
        <a href="kategorija.php?kategorija=training">Svi članci o treningu</a>
    </div>
    <div class="article-grid">
        <?php if (count($trainingClanci) > 0): ?>
            <?php foreach ($trainingClanci as $clanak): ?>
                <?php prikazi_karticu_clanka($clanak); ?>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="empty-state">Trenutno nema objavljenih članaka o treningu.</p>
        <?php endif; ?>
    </div>
</section>

<section class="content-section">
    <div class="section-heading nutrition-heading">
        <div>
            <p class="eyebrow">Pokreni napredak</p>
            <h2>Prehrana</h2>
        </div>
        <a href="kategorija.php?kategorija=nutrition">Svi članci o prehrani</a>
    </div>
    <div class="article-grid">
        <?php if (count($nutritionClanci) > 0): ?>
            <?php foreach ($nutritionClanci as $clanak): ?>
                <?php prikazi_karticu_clanka($clanak); ?>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="empty-state">Trenutno nema objavljenih članaka o prehrani.</p>
        <?php endif; ?>
    </div>
</section>

<?php
prikazi_podnozje();
mysqli_close($dbc);
?>