<?php
require __DIR__ . '/../inc/fonction.php';

exiger_benevole();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    verifier_post();
    $id = (int)( $_POST['id'] ?? 0);

    $outil = requete('SELECT `nom`, `retirer` FROM `outils` WHERE `id` = (?)', [$id])->fetch();

    if (!$outil) {
        flash("cet outil n'existe pas", 'erreur');
        redirect(url('admin/outils.php'));
    }
    if ($outil['retirer'] == 1) {
        flash("cet outil a déjà été retiré", 'erreur');
        redirect(url('admin/outils.php'));
    }
    if (outil_en_cours_emprunt($id)) {
        flash("cet outil est en cours d'emprunt, impossible de le retirer", 'erreur');
        redirect(url('admin/outils.php'));
    }

    $nom = $outil['nom'];
    requete("UPDATE `emprunts` SET `statut` = 'annule' WHERE `outils_id` = (?) AND `statut` = 'en_attente'", [$id]);
    requete("UPDATE `outils` SET `retirer` = '1' WHERE `outils`.`id` = (?)", [$id]);
    flash("l'outil $nom a bien été retiré ");
    redirect(url('admin/outils.php'));

} else {
    flash("il faut passer par le tableau", 'erreur');
    redirect(url('admin/outils.php'));
}


