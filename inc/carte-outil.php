<?php
// Carte d'un outil (catalogue, accueil, page association). À inclure dans une boucle qui définit $outil.
?>
<article class="carte-outil">
    <a href="<?= e(url('page/catalogue/outil.php?id=' . $outil['id'])) ?>">
        <img src="<?= e(photo_outil($outil['photo'])) ?>" alt="<?= $outil['nom'] ?>" loading="lazy">
        <div class="carte-outil-corps">
            <span class="etiquette"><?= $outil['categorie'] ?></span>
            <h3><?= $outil['nom'] ?></h3>
            <?php if ($outil['disponible']): ?>
                <span class="dispo dispo-oui">● Disponible</span>
            <?php else: ?>
                <span class="dispo dispo-non">● Emprunté</span>
            <?php endif; ?>
        </div>
    </a>
</article>
