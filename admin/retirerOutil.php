<?php
// Administration – retrait d'un outil du catalogue (F10), sans le supprimer de la base
// (RG9 : l'historique des emprunts est gardé). Refusé si l'outil est en cours d'emprunt (RG8).
// Script de traitement uniquement : il n'affiche rien et renvoie toujours vers la liste des outils.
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
    // Les demandes en attente pour cet outil sont annulées, puis l'outil est retiré (retirer = 1)
    requete("UPDATE `emprunts` SET `statut` = 'annule' WHERE `outils_id` = (?) AND `statut` = 'en_attente'", [$id]);
    requete("UPDATE `outils` SET `retirer` = '1' WHERE `outils`.`id` = (?)", [$id]);
    flash("l'outil $nom a bien été retiré ");
    redirect(url('admin/outils.php'));

} else {
    flash("il faut passer par le tableau", 'erreur');
    redirect(url('admin/outils.php'));
}


