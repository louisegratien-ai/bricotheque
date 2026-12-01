<?php ?>
<article class="carte-outil">
    <a href="<?= e(url('outil.php?id=' . $outil['id'])) ?>">
        <img src="<?= e(photo_outil($outil['photo'])) ?>" alt="<?= e($outil['nom']) ?>" loading="lazy">
        <div class="carte-outil-corps">
            <span class="etiquette"><?= e($outil['categorie']) ?></span>
            <h3><?= e($outil['nom']) ?></h3>
            <?php if ($outil['disponible']): ?>
                <span class="dispo dispo-oui">● Disponible</span>
            <?php else: ?>
                <span class="dispo dispo-non">● Emprunté</span>
            <?php endif; ?>
        </div>
    </a>
</article>
