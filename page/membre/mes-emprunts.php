<?php
// Mes emprunts (F7) : demandes en attente, emprunts en cours et historique, avec statut et retards bien visibles.
// Annulation d'une demande tant qu'elle n'est pas validée (F8).
require __DIR__ . '/../../inc/fonction.php';
exiger_connexion();
$titre = 'Mes emprunts';
$metaDescription = 'Suivi des réservations et des emprunts à La Bricothèque : dates, statuts et retards.';

// F8 : annulation, seulement si la demande appartient au membre et est encore « en attente »
// (conditions dans le WHERE : impossible d'annuler la demande d'un autre ou une demande déjà validée)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_post();
    $req = requete("UPDATE emprunts SET statut = 'annule' WHERE id = ? AND membres_id = ? AND statut = 'en_attente'",
                   [(int) ($_POST['annuler'] ?? 0), user()['id']]);
    if ($req->rowCount()) {
        flash('Ta réservation a été annulée.');
    } else {
        flash('Cette réservation ne peut plus être annulée : elle a déjà été validée.', 'erreur');
    }
    redirect(url('page/membre/mes-emprunts.php'));
}

// Tous les emprunts du membre, avec le nom de l'outil et l'avis éventuel
$emprunts = requete("SELECT em.*, o.nom AS outil, o.retirer, a.id AS avis_id, a.note
                     FROM emprunts em
                     JOIN outils o     ON o.id = em.outils_id
                     LEFT JOIN avis a  ON a.emprunts_id = em.id
                     WHERE em.membres_id = ?
                     ORDER BY em.date_demande DESC", [user()['id']])->fetchAll();

// Séparation entre « en cours / en attente » et « historique », et repérage des retards
$actifs = array_filter($emprunts, fn($em) => in_array($em['statut'], ['en_attente', 'en_cours']));
$passes = array_filter($emprunts, fn($em) => in_array($em['statut'], ['rendu', 'annule']));
$enRetard = array_filter($actifs, fn($em) => jours_retard($em) > 0);

// L1 : état de la cotisation de l'année en cours (sans elle, pas de réservation possible)
$anneeEnCours = (int) date('Y');
$cotisation = requete("SELECT `montant`, `moyen`, `date_paiement` FROM `adhesions` WHERE `membres_id` = ? AND `annee` = ?",
                      [user()['id'], $anneeEnCours])->fetch();

require __DIR__ . '/../../inc/header.php';
?>
<h1>Mes emprunts</h1>

<?php if ($cotisation): ?>
    <p class="aide">Cotisation <?= $anneeEnCours ?> : <span class="statut statut-rendu">À jour</span>
       réglée le <?= date_fr($cotisation['date_paiement']) ?>
       (<?= number_format($cotisation['montant'], 2, ',', ' ') ?> €, <?= MOYEN_PAIEMENT[$cotisation['moyen']] ?? $cotisation['moyen'] ?>).</p>
<?php else: ?>
    <p class="alerte alerte-erreur">Ta cotisation <?= $anneeEnCours ?> n'est pas encore réglée : tu ne peux pas réserver pour le moment.
       Passe la payer au local pendant une permanence (<?= e(ASSO_HORAIRES) ?>), en espèces ou par chèque.</p>
<?php endif; ?>

<?php if ($enRetard): ?>
    <p class="alerte alerte-erreur">⚠ Tu as un emprunt en retard. Rapporte l'outil au local au plus vite :
       tu ne peux plus faire de nouvelle réservation en attendant.</p>
<?php endif; ?>
<p class="aide">Réservations et emprunts en cours : <strong><?= count($actifs) ?> / <?= MAX_EMPRUNTS ?></strong></p>

<?php foreach (['En cours et en attente' => $actifs, 'Historique' => $passes] as $titreListe => $liste): ?>
    <h2 class="titre-section"><?= $titreListe ?></h2>
    <?php if (!$liste): ?>
        <p>Aucun emprunt. <a href="<?= e(url('page/catalogue/catalogue.php')) ?>">Parcourir le catalogue</a></p>
    <?php else: ?>
    <div class="tableau-scroll">
    <table class="tableau">
        <thead><tr><th>Outil</th><th>Demandé le</th><th>Début</th><th>Retour prévu</th><th>Retour réel</th><th>Statut</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($liste as $em): ?>
            <tr class="<?= jours_retard($em) ? 'ligne-retard' : '' ?>">
                <td>
                    <?php if (!$em['retirer']): ?>
                        <a href="<?= e(url('page/catalogue/outil.php?id=' . (int) $em['outils_id'])) ?>"><?= $em['outil'] ?></a>
                    <?php else: ?>
                        <?= $em['outil'] ?> <small>(retiré du catalogue)</small>
                    <?php endif; ?>
                </td>
                <td><?= date_fr($em['date_demande']) ?></td>
                <td><?= date_fr($em['date_debut']) ?></td>
                <td><?= date_fr($em['date_retour_prevue']) ?></td>
                <td><?= date_fr($em['date_retour_reel']) ?></td>
                <td><?= badge_statut($em) ?></td>
                <td class="actions">
                    <?php if ($em['statut'] === 'en_attente'): ?>
                        <?php // Confirmation avec l'attribut HTML popover : une fenêtre de confirmation sans JavaScript ?>
                        <button class="btn btn-petit btn-danger" popovertarget="annuler-<?= (int) $em['id'] ?>">Annuler</button>
                        <div id="annuler-<?= (int) $em['id'] ?>" popover class="popup">
                            <p>Annuler la réservation de <strong><?= $em['outil'] ?></strong> ?</p>
                            <form method="post">
                                <?= csrf_champ() ?>
                                <button class="btn btn-danger" name="annuler" value="<?= (int) $em['id'] ?>">Oui, annuler</button>
                                <button type="button" class="btn btn-contour" popovertarget="annuler-<?= (int) $em['id'] ?>" popovertargetaction="hide">Non</button>
                            </form>
                        </div>
                    <?php elseif ($em['statut'] === 'rendu' && $em['avis_id']): ?>
                        <?= etoiles($em['note']) ?>
                    <?php elseif ($em['statut'] === 'rendu' && !$em['retirer']): ?>
                        <a class="btn btn-petit btn-contour" href="avis.php?emprunt=<?= (int) $em['id'] ?>">Donner mon avis</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <?php endif; ?>
<?php endforeach; ?>
<?php require __DIR__ . '/../../inc/footer.php'; ?>
