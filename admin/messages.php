<?php
// Administration – messages reçus par le formulaire de contact, à traiter ou déjà traités.
require_once __DIR__ . '/../inc/fonction.php';
exiger_benevole();
$titre = 'Messages';

$filtre = ($_GET['filtre'] ?? '') === 'traites' ? 'traites' : 'a_traiter';

// Marquer un message comme traité, ou le remettre à traiter
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_post();
    $traite = ($_POST['action'] ?? '') === 'traiter' ? 1 : 0;
    requete('UPDATE messages SET traite = ? WHERE id = ?',
            [$traite, (int) ($_POST['id'] ?? 0)]);
    flash($traite ? 'Message marqué comme traité.' : 'Message remis dans « À traiter ».');
    redirect(url('admin/messages.php?filtre=' . $filtre));
}

// Messages de l'onglet choisi, du plus récent au plus ancien
$messages = requete('SELECT ms.* FROM messages ms
                     WHERE ms.traite = ? ORDER BY ms.date_envoi DESC', [$filtre === 'traites' ? 1 : 0])->fetchAll();
$nbATraiter = nb_messages_a_traiter();

require __DIR__ . '/../inc/header.php';
?>
<h1>Messages de contact</h1>
<p class="aide">Réponds directement par e-mail en cliquant sur l'adresse de l'expéditeur, puis marque le message comme traité.</p>

<nav class="filtres">
    <a href="?filtre=a_traiter" class="<?= $filtre === 'a_traiter' ? 'actif' : '' ?>">À traiter (<?= $nbATraiter ?>)</a>
    <a href="?filtre=traites" class="<?= $filtre === 'traites' ? 'actif' : '' ?>">Traités</a>
</nav>

<?php if (!$messages): ?>
    <p class="carte message-centre"><?= $filtre === 'traites' ? 'Aucun message traité.' : 'Aucun message en attente. 🎉' ?></p>
<?php endif; ?>

<?php foreach ($messages as $m): ?>
    <article class="carte message-recu <?= $m['traite'] ? 'traite' : '' ?>">
        <header>
            <h2><?= $m['sujet'] ?></h2>
            <p class="aide">
                De <strong><?= $m['nom'] ?></strong>
                – <a href="mailto:<?= $m['email'] ?>?subject=<?= rawurlencode('Re : ' . html_entity_decode($m['sujet'], ENT_QUOTES)) ?>"><?= $m['email'] ?></a>
                <?= $m['membres_id'] ? '<span class="etiquette">Membre</span>' : '' ?>
                – le <?= date_fr($m['date_envoi']) ?> à <?= date('H\hi', strtotime($m['date_envoi'])) ?>
            </p>
        </header>
        <p><?= nl2br($m['contenu']) ?></p>
        <form method="post">
            <?= csrf_champ() ?>
            <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
            <?php if ($m['traite']): ?>
                <button class="btn btn-petit btn-contour" name="action" value="rouvrir">Remettre à traiter</button>
            <?php else: ?>
                <button class="btn btn-petit" name="action" value="traiter">✓ Marquer comme traité</button>
            <?php endif; ?>
        </form>
    </article>
<?php endforeach; ?>
<?php require __DIR__ . '/../inc/footer.php'; ?>
