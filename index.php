<?php
// Accueil (F1) : présentation de l'association et outils récemment ajoutés au catalogue.
require __DIR__ . '/inc/fonction.php';
$titre = 'Accueil';
$metaDescription = "Association de quartier à Rouen, La Bricothèque prête perceuses, scies, ponceuses et outils de jardin à ses adhérents pour 15 € par an.";

// Les 3 outils les plus récemment ajoutés, mis en avant
$vedettes = db()->query(sql_outils() . ' ORDER BY o.date_ajout DESC, o.id DESC LIMIT 3')->fetchAll();

require __DIR__ . '/inc/header.php';
?>
<section class="hero">
    <img src="<?= e(url('img/atelier-jardin.jpg')) ?>" alt="Atelier de jardinage de La Bricothèque : outils suspendus, établi et brouette" class="hero-image" width="1400" height="788">
    <div class="hero-texte">
        <h1>Emprunte plutôt qu'acheter !</h1>
        <p>La Bricothèque est une association de quartier qui prête des outils de bricolage
           et de jardinage à ses adhérents. Perceuse, ponceuse, échelle… pourquoi acheter
           un outil qui servira deux fois par an ?</p>
        <a class="btn" href="<?= e(url('page/association/association.php')) ?>">Découvrir l'asso</a>
    </div>
</section>

<section>
    <h2 class="titre-section">Outils en vedette</h2>
    <?php if ($vedettes): ?>
        <div class="grille-outils grille-3">
            <?php foreach ($vedettes as $outil) { require __DIR__ . '/inc/carte-outil.php'; } ?>
        </div>
    <?php else: ?>
        <p>Aucun outil pour le moment.</p>
    <?php endif; ?>
    <p class="centre"><a class="btn" href="<?= e(url('page/catalogue/catalogue.php')) ?>">Voir tout le catalogue</a></p>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
