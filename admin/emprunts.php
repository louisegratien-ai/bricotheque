<?php
// Administration – gestion des emprunts (F11) et des retards (F12) : valider une demande quand l'outil
// est remis, refuser une demande, enregistrer un retour. Les retards ressortent en premier, avec leur nombre de jours.
require_once __DIR__ . '/../inc/fonction.php';
exiger_benevole();
$titre = 'Gérer les emprunts';

// Filtres de la liste (onglets)
$onglets = [
    'actifs'     => 'À traiter',
    'en_attente' => 'En attente',
    'en_cours'   => 'En cours',
    'retard'     => 'En retard',
    'historique' => 'Historique',
    'tous'       => 'Tous',
];
$filtre = array_key_exists($_GET['filtre'] ?? '', $onglets) ? $_GET['filtre'] : 'actifs';

// Actions sur un emprunt (formulaires POST avec jeton CSRF). Chaque action vérifie le statut actuel :
// on ne valide qu'une demande en attente, on n'enregistre le retour que d'un emprunt en cours.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_post();
    $em = requete('SELECT em.*, o.nom AS outil FROM emprunts em JOIN outils o ON o.id = em.outils_id WHERE em.id = ?',
                  [(int) ($_POST['id'] ?? 0)])->fetch();
    $action = $_POST['action'] ?? '';

    if (!$em) {
        flash('Emprunt introuvable.', 'erreur');
    } elseif ($action === 'valider' && $em['statut'] === 'en_attente') {
        // Impossible de remettre l'outil s'il est encore chez un autre membre
        if (outil_en_cours_emprunt((int) $em['outils_id'])) {
            flash('Impossible de valider : « ' . $em['outil'] . ' » n\'est pas encore revenu au local.', 'erreur');
        } else {
            requete("UPDATE emprunts SET statut = 'en_cours' WHERE id = ?", [$em['id']]);
            flash('Demande validée : « ' . $em['outil'] . ' » est remis au membre.');
        }
    } elseif ($action === 'refuser' && $em['statut'] === 'en_attente') {
        requete("UPDATE emprunts SET statut = 'annule' WHERE id = ?", [$em['id']]);
        flash('Demande refusée.');
    } elseif ($action === 'retour' && $em['statut'] === 'en_cours') {
        requete("UPDATE emprunts SET statut = 'rendu', date_retour_reel = ? WHERE id = ?", [date('Y-m-d'), $em['id']]);
        flash('Retour enregistré : « ' . $em['outil'] . ' » est de nouveau disponible.');
    } else {
        flash('Cette action n\'est pas possible pour cet emprunt.', 'erreur');
    }
    redirect(url('admin/emprunts.php?filtre=' . $filtre));
}

// Condition SQL de chaque onglet
$conditions = [
    'actifs'     => "WHERE em.statut IN ('en_attente', 'en_cours')",
    'en_attente' => "WHERE em.statut = 'en_attente'",
    'en_cours'   => "WHERE em.statut = 'en_cours'",
    'retard'     => "WHERE em.statut = 'en_cours' AND em.date_retour_prevue < ?",
    'historique' => "WHERE em.statut IN ('rendu', 'annule')",
    'tous'       => '',
];
$params = $filtre === 'retard' ? [date('Y-m-d')] : [];

$emprunts = requete("SELECT em.*, o.nom AS outil, o.retirer, m.pseudo, m.email
                     FROM emprunts em
                     JOIN outils o  ON o.id = em.outils_id
                     JOIN membres m ON m.id = em.membres_id
                     {$conditions[$filtre]}
                     ORDER BY em.date_retour_prevue", $params)->fetchAll();

// Les retards les plus importants en premier (F12)
usort($emprunts, fn($a, $b) => jours_retard($b) <=> jours_retard($a));

require __DIR__ . '/../inc/header.php';
?>
<h1>Réservations et emprunts</h1>

<nav class="filtres" aria-label="Filtrer les emprunts">
    <?php foreach ($onglets as $cle => $libelle): ?>
        <a href="?filtre=<?= $cle ?>" class="<?= $filtre === $cle ? 'actif' : '' ?>"><?= $libelle ?></a>
    <?php endforeach; ?>
</nav>

<?php if (!$emprunts): ?>
    <p class="carte message-centre">Aucun emprunt dans cette liste.</p>
<?php else: ?>
<div class="tableau-scroll">
<table class="tableau">
    <thead><tr><th>Membre</th><th>Outil</th><th>Demandé le</th><th>Début</th><th>Retour prévu</th><th>Retour réel</th><th>Statut</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($emprunts as $em): ?>
        <tr class="<?= jours_retard($em) ? 'ligne-retard' : '' ?>">
            <td><strong><?= $em['pseudo'] ?></strong><br><small><?= $em['email'] ?></small></td>
            <td><?= $em['outil'] ?><?= $em['retirer'] ? ' <small>(retiré)</small>' : '' ?></td>
            <td><?= date_fr($em['date_demande']) ?></td>
            <td><?= date_fr($em['date_debut']) ?></td>
            <td><?= date_fr($em['date_retour_prevue']) ?></td>
            <td><?= date_fr($em['date_retour_reel']) ?></td>
            <td><?= badge_statut($em) ?>
            </td>
            <td class="actions">
                <?php if (in_array($em['statut'], ['en_attente', 'en_cours'])): ?>
                    <form method="post">
                        <?= csrf_champ() ?>
                        <input type="hidden" name="id" value="<?= (int) $em['id'] ?>">
                        <?php if ($em['statut'] === 'en_attente'): ?>
                            <button class="btn btn-petit" name="action" value="valider">Valider (outil remis)</button>
                            <button class="btn btn-petit btn-danger" name="action" value="refuser">Refuser</button>
                        <?php else: ?>
                            <button class="btn btn-petit" name="action" value="retour">Enregistrer le retour</button>
                        <?php endif; ?>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>
<?php require __DIR__ . '/../inc/footer.php'; ?>
