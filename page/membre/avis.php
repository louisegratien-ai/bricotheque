<?php
// Laisser un avis (O4) : note sur 5 et commentaire après le retour d'un outil.
// Possible seulement pour ses propres emprunts rendus, une seule fois, et si l'outil est encore au catalogue.
require __DIR__ . '/../../inc/fonction.php';
exiger_connexion();
$titre = 'Donner mon avis';
$metaDescription = 'Note et commentaire sur un outil emprunté à La Bricothèque.';

$empruntId = (int) ($_GET['emprunt'] ?? 0);
// L'emprunt doit appartenir au membre, être rendu, ne pas avoir d'avis, et l'outil être encore au catalogue
$emprunt = requete("SELECT em.*, o.nom AS outil FROM emprunts em
                    JOIN outils o ON o.id = em.outils_id
                    LEFT JOIN avis a ON a.emprunts_id = em.id
                    WHERE em.id = ? AND em.membres_id = ? AND em.statut = 'rendu' AND a.id IS NULL AND o.retirer = 0",
                   [$empruntId, user()['id']])->fetch();
if (!$emprunt) {
    page_message(404, 'Avis impossible', "Cet emprunt n'existe pas, n'est pas encore rendu ou a déjà reçu un avis.", 'page/membre/mes-emprunts.php', 'Retour à mes emprunts');
}

$note = (int) ($_POST['note'] ?? 0);
$commentaire = trim(e($_POST['commentaire'] ?? '')); // échappé à l'entrée
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_post();
    if ($note < 1 || $note > 5) {
        $erreurs['note'] = 'Choisis une note entre 1 et 5 étoiles.';
    }
    if (mb_strlen($commentaire) > 1000) {
        $erreurs['commentaire'] = 'Le commentaire ne doit pas dépasser 1000 caractères.';
    }
    if (!$erreurs) {
        requete('INSERT INTO avis (emprunts_id, note, commentaire) VALUES (?, ?, ?)',
                [$emprunt['id'], $note, $commentaire !== '' ? $commentaire : null]);
        flash('Merci ! Ton avis est publié sur la fiche de l\'outil.');
        redirect(url('page/catalogue/outil.php?id=' . (int) $emprunt['outils_id']));
    }
}

require __DIR__ . '/../../inc/header.php';
?>
<section class="carte formulaire">
    <h1>Ton avis sur « <?= $emprunt['outil'] ?> »</h1>
    <p class="aide">Emprunté du <?= date_fr($emprunt['date_debut']) ?> au <?= date_fr($emprunt['date_retour_reel']) ?></p>
    <form method="post" novalidate>
        <?= csrf_champ() ?>
        <fieldset class="choix-note <?= classe_champ($erreurs, 'note') ?>">
            <legend>Note</legend>
            <?php for ($i = 5; $i >= 1; $i--): ?>
                <input type="radio" id="note<?= $i ?>" name="note" value="<?= $i ?>" <?= $note === $i ? 'checked' : '' ?>>
                <label for="note<?= $i ?>" title="<?= $i ?> sur 5">★</label>
            <?php endfor; ?>
        </fieldset>
        <?= erreur_champ($erreurs, 'note') ?>

        <label for="commentaire">Commentaire <small>(facultatif)</small></label>
        <textarea id="commentaire" name="commentaire" rows="4" maxlength="1000" class="<?= classe_champ($erreurs, 'commentaire') ?>"><?= $commentaire ?></textarea>
        <?= erreur_champ($erreurs, 'commentaire') ?>

        <button class="btn btn-large">Publier mon avis</button>
    </form>
</section>
<?php require __DIR__ . '/../../inc/footer.php'; ?>
