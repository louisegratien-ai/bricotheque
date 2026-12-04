<?php
// Administration – tableau de bord (F9) : chiffres clés et accès rapides. Réservé aux bénévoles.
require_once __DIR__ . '/../inc/fonction.php';
exiger_benevole();
$titre = 'Tableau de bord';

$nbOutils  = db()->query('SELECT COUNT(*) FROM outils WHERE retirer = 0')->fetchColumn();
$nbAttente = db()->query("SELECT COUNT(*) FROM emprunts WHERE statut = 'en_attente'")->fetchColumn();
$nbEnCours = db()->query("SELECT COUNT(*) FROM emprunts WHERE statut = 'en_cours'")->fetchColumn();
// Emprunts en cours dont la date de retour prévue est dépassée (RG6)
$nbRetards = requete("SELECT COUNT(*) FROM emprunts WHERE statut = 'en_cours' AND date_retour_prevue < ?", [date('Y-m-d')])->fetchColumn();
$nbMembres = db()->query('SELECT COUNT(*) FROM membres')->fetchColumn();

require __DIR__ . '/../inc/header.php';
?>
<h1>Bonjour <?= user()['pseudo'] ?> 👋</h1>

<div class="stats">
    <a class="stat stat-orange" href="emprunts.php?filtre=en_attente"><strong><?= $nbAttente ?></strong>demande(s) à valider</a>
    <a class="stat" href="emprunts.php?filtre=en_cours"><strong><?= $nbEnCours ?></strong>emprunt(s) en cours</a>
    <a class="stat stat-alerte" href="emprunts.php?filtre=retard"><strong><?= $nbRetards ?></strong>en retard</a>
    <a class="stat" href="outils.php"><strong><?= $nbOutils ?></strong>outils au catalogue</a>
    <a class="stat" href="membres.php"><strong><?= $nbMembres ?></strong>membres</a>
    <a class="stat stat-orange" href="messages.php"><strong><?= nb_messages_a_traiter() ?></strong>message(s) à traiter</a>
</div>

<div class="actions-admin">
    <a class="btn" href="outilForm.php">+ Ajouter un outil</a>
    <a class="btn btn-contour" href="categorie.php">+ Ajouter une catégorie</a>
</div>
<?php require __DIR__ . '/../inc/footer.php'; ?>
