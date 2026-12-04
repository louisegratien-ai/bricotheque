<?php
// Pied de page commun : navigation, permanences, adresse et contact. Ferme le <main> ouvert par header.php.
?>
</main>
<footer class="pied">
    <div class="conteneur pied-inner">
        <nav class="pied-nav" aria-label="Pied de page">
            <h3>Navigation</h3>
            <a href="<?= e(url('index.php')) ?>">Accueil</a>
            <a href="<?= e(url('page/association/association.php')) ?>">L'association</a>
            <a href="<?= e(url('page/catalogue/catalogue.php')) ?>">Catalogue</a>
            <a href="<?= e(url('page/association/contact.php')) ?>">Contact</a>
        </nav>
        <div class="pied-infos">
            <img src="<?= e(url('img/logo.png')) ?>" alt="La Bricothèque" class="pied-logo">
            <p><strong>Permanences :</strong> <?= e(ASSO_HORAIRES) ?></p>
            <p><strong>Local :</strong> <?= e(ASSO_ADRESSE) ?></p>
            <p><small>Adhésion <?= e(ASSO_COTISATION) ?>, payée au local</small></p>
        </div>
        <div class="pied-contact">
            <h3>Contact</h3>
            <p><a href="tel:<?= e(str_replace(' ', '', ASSO_TEL)) ?>"><?= e(ASSO_TEL) ?></a></p>
            <p><a href="mailto:<?= e(ASSO_EMAIL) ?>"><?= e(ASSO_EMAIL) ?></a></p>
            <p><a href="https://www.instagram.com/<?= e(ASSO_INSTAGRAM) ?>/" rel="noopener" target="_blank">Instagram : @<?= e(ASSO_INSTAGRAM) ?></a></p>
        </div>
    </div>
    <p class="copyright">© <?= date('Y') ?> La Bricothèque – Association de prêt d'outils à Rouen</p>
</footer>
</body>
</html>
