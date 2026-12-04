<?php
// Administration – liste des membres (O5) : nombre d'emprunts, emprunts en cours et retards de chacun.
require_once __DIR__ . '/../inc/fonction.php';
exiger_benevole();
$titre = 'Membres';

// COUNT(CASE ...) ne compte que les emprunts qui remplissent la condition ;
// le LEFT JOIN garde aussi les membres qui n'ont jamais emprunté
$membres = requete("SELECT m.id, m.pseudo, m.email, m.date_inscription, m.est_benevole,
                           COUNT(CASE WHEN em.statut IN ('en_cours', 'rendu') THEN 1 END) AS nb_emprunts,
                           COUNT(CASE WHEN em.statut = 'en_cours' THEN 1 END) AS nb_en_cours,
                           COUNT(CASE WHEN em.statut = 'en_cours' AND em.date_retour_prevue < ? THEN 1 END) AS nb_retards
                    FROM membres m
                    LEFT JOIN emprunts em ON em.membres_id = m.id
                    GROUP BY m.id, m.pseudo, m.email, m.date_inscription, m.est_benevole
                    ORDER BY m.pseudo", [date('Y-m-d')])->fetchAll();

require __DIR__ . '/../inc/header.php';
?>
<h1>Membres</h1>
<p class="aide">Le nombre d'emprunts compte les emprunts en cours et rendus (hors demandes en attente ou annulées).</p>

<div class="tableau-scroll">
<table class="tableau">
    <thead><tr><th>Pseudo</th><th>E-mail</th><th>Inscrit le</th><th>Emprunts</th><th>En cours</th><th>Retards</th></tr></thead>
    <tbody>
    <?php foreach ($membres as $m): ?>
        <tr class="<?= $m['nb_retards'] ? 'ligne-retard' : '' ?>">
            <td><strong><?= $m['pseudo'] ?></strong><?= $m['est_benevole'] ? ' <span class="badge-benevole">Bénévole</span>' : '' ?></td>
            <td><?= $m['email'] ?></td>
            <td><?= date_fr($m['date_inscription']) ?></td>
            <td><strong><?= (int) $m['nb_emprunts'] ?></strong></td>
            <td><?= (int) $m['nb_en_cours'] ?></td>
            <td><?= $m['nb_retards'] ? '<span class="badge-retard">⚠ ' . (int) $m['nb_retards'] . '</span>' : '0' ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php require __DIR__ . '/../inc/footer.php'; ?>
