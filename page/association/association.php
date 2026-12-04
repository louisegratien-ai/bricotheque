<?php
// Page « L'association » (F1) : fonctionnement du prêt, infos pratiques (adresse, horaires, adhésion)
// et derniers outils arrivés.
require __DIR__ . '/../../inc/fonction.php';
$titre = "L'Association";

// 6 derniers outils ajoutés, et chiffres affichés dans la présentation
$derniers = db()->query(sql_outils() . ' ORDER BY o.date_ajout DESC, o.id DESC LIMIT 6')->fetchAll();
$nbOutils = db()->query('SELECT COUNT(*) FROM outils WHERE retirer = 0')->fetchColumn();
$nbCategories = db()->query('SELECT COUNT(*) FROM categories')->fetchColumn();

require __DIR__ . '/../../inc/header.php';
?>
<div class="page-asso">
    <aside class="carte presentation-asso">
        <h1>L'association</h1>
        <p>La Bricothèque est une bibliothèque d'outils à Rouen : au lieu d'emprunter des livres,
           nos adhérents empruntent des outils pour leurs travaux. Plus de <?= (int) $nbOutils ?> outils
           répartis en <?= (int) $nbCategories ?> catégories vous attendent.</p>

        <h2>Infos pratiques</h2>
        <ul class="infos">
            <li><strong>Local :</strong> <?= e(ASSO_ADRESSE) ?></li>
            <li><strong>Permanences :</strong> <?= e(ASSO_HORAIRES) ?></li>
            <li><strong>Adhésion :</strong> <?= e(ASSO_COTISATION) ?>, payée au local en espèces ou par chèque</li>
            <li><strong>Téléphone :</strong> <?= e(ASSO_TEL) ?> <small>(<?= e(ASSO_TEL_NOTE) ?>)</small></li>
        </ul>
        <a class="btn btn-contour" href="<?= e(url('page/association/contact.php')) ?>">Nous contacter</a>
        <?php if (!user()): ?>
            <a class="btn" href="<?= e(url('page/authentification/inscription.php')) ?>">Créer mon compte</a>
        <?php endif; ?>
    </aside>

    <section>
        <h2 class="titre-section">Comment ça marche ?</h2>
        <ol class="etapes">
            <li><strong>Créez votre compte</strong> sur le site : c'est gratuit et vous pouvez réserver tout de suite.</li>
            <li><strong>Réservez un outil</strong> en choisissant une date de retrait et une date de retour,
                toujours un <strong>mercredi ou un samedi</strong> (jours de permanence).
                Un emprunt dure <?= DUREE_MAX ?> jours maximum à partir du retrait.</li>
            <li><strong>Un bénévole valide</strong> votre demande.</li>
            <li><strong>Venez chercher l'outil</strong> au local pendant la permanence prévue.
                Lors du premier retrait, réglez votre cotisation de <?= e(ASSO_COTISATION) ?> (espèces ou chèque).</li>
            <li><strong>Rapportez-le</strong> à la date prévue, pendant une permanence.</li>
        </ol>
        <p class="carte-info">Exemple : retrait le samedi 5, retour au plus tard le samedi 19.</p>

        <h2 class="titre-section">Derniers outils arrivés</h2>
        <div class="grille-outils grille-3">
            <?php foreach ($derniers as $outil) { require __DIR__ . '/../../inc/carte-outil.php'; } ?>
        </div>
    </section>
</div>
<?php require __DIR__ . '/../../inc/footer.php'; ?>
