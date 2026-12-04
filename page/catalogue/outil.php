<?php
// Fiche d'un outil (F3) et formulaire de réservation (F6), avec les avis des membres en bas (O4).
// Si l'outil n'existe pas ou a été retiré du catalogue, la page l'indique clairement (404).
require __DIR__ . '/../../inc/fonction.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$outil = $id ? requete(sql_outils() . ' AND o.id = ?', [$id])->fetch() : false;


if (!$outil) {
    page_message(404, 'Outil introuvable', "L'outil demandé n'existe pas ou a été retiré du catalogue.", 'page/catalogue/catalogue.php', 'Retour au catalogue');
}


// Premier emprunt du membre : on lui rappelle que la cotisation se paie au local
$premierEmprunt = user() && requete("SELECT COUNT(*) FROM emprunts WHERE membres_id = ? AND statut IN ('en_cours', 'rendu')",
                                    [user()['id']])->fetchColumn() == 0;


$erreurs = [];
$debut = $_POST['date_debut'] ?? '';
$fin   = $_POST['date_fin'] ?? '';

// Envoi d'une réservation : réservé aux membres connectés (RG2), règles vérifiées par erreurs_reservation()
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_post();
    exiger_connexion();
    $erreurs = erreurs_reservation(user()['id'], $outil, $debut, $fin);

    if (!$erreurs) {
        // Nouvelle demande enregistrée « en attente » jusqu'à sa validation par un bénévole (RG6)
        requete("INSERT INTO emprunts (membres_id, outils_id, date_demande, date_debut, date_retour_prevue, statut)
                 VALUES (?, ?, ?, ?, ?, 'en_attente')",
                [user()['id'], $outil['id'], date('Y-m-d'), $debut, $fin]);
        flash('Réservation enregistrée ! Elle est « en attente » jusqu\'à sa validation par un bénévole. '
            . 'Retrait au local le ' . date_longue($debut) . ' pendant la permanence.'
            . ($premierEmprunt ? ' ' . ASSO_COTISATION_INFO : ''));
        redirect(url('page/membre/mes-emprunts.php'));
    }
}


// Périodes déjà réservées pour cet outil, affichées pour aider à choisir ses dates (RG3)
$periodes = requete("SELECT date_debut, date_retour_prevue FROM emprunts
                     WHERE outils_id = ? AND statut IN ('en_attente', 'en_cours') AND date_retour_prevue >= ?
                     ORDER BY date_debut", [$outil['id'], date('Y-m-d')])->fetchAll();


// Avis laissés sur cet outil (O4) et note moyenne
$avis = requete("SELECT a.*, m.pseudo FROM avis a
                 JOIN emprunts em ON em.id = a.emprunts_id
                 JOIN membres m   ON m.id = em.membres_id
                 WHERE em.outils_id = ? ORDER BY a.id DESC", [$outil['id']])->fetchAll();
$moyenne = $avis ? array_sum(array_column($avis, 'note')) / count($avis) : null;

$titre = $outil['nom'];
// Description de la fiche : nom et description de l'outil (coupée proprement par meta_description())
$metaDescription = $outil['nom'] . ' à emprunter à La Bricothèque (Rouen) : ' . $outil['description'];
require __DIR__ . '/../../inc/header.php';
?>
<p><a href="<?= e(url('page/catalogue/catalogue.php?cat=' . (int) $outil['categories_id'])) ?>" class="retour">← Retour au catalogue</a></p>

<article class="fiche-outil carte">
    <img src="<?= e(photo_outil($outil['photo'])) ?>" alt="<?= $outil['nom'] ?>" class="fiche-photo">

    <div class="fiche-infos">
        <span class="etiquette"><?= $outil['categorie'] ?></span>
        <h1><?= $outil['nom'] ?></h1>
        <?php if ($moyenne): ?>
            <p><?= etoiles($moyenne) ?> <small><?= number_format($moyenne, 1, ',', '') ?>/5 (<?= count($avis) ?> avis)</small></p>
        <?php endif; ?>

        <p>
            <?= $outil['disponible'] ? '<span class="dispo dispo-oui">● Disponible</span>' : '<span class="dispo dispo-non">● Actuellement emprunté</span>' ?>
            <span class="etat etat-<?= strtolower($outil['etat']) ?>">État : <?= $outil['etat'] ?></span>
        </p>
        <div class="description"><?= nl2br($outil['description']) ?></div>

        <?php if ($periodes): ?>
            <div class="periodes">
                <strong>Déjà réservé :</strong>
                <?php foreach ($periodes as $p): ?>
                    <span>du <?= date_fr($p['date_debut']) ?> au <?= date_fr($p['date_retour_prevue']) ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!$outil['disponible']): ?>
            <p class="carte-info">Cet outil sera de nouveau réservable dès son retour au local.</p>
        <?php elseif (user()): ?>
            <?php $dates = dates_permanence(); ?>
            <form method="post" class="form-reservation" novalidate>
                <h2>Réserver cet outil</h2>
                <p class="aide">Les outils se retirent et se rapportent au local pendant les permanences :
                   <strong><?= e(ASSO_HORAIRES) ?></strong>. Durée maximale : <?= DUREE_MAX ?> jours à partir du retrait
                   (ex. : retrait un samedi, retour au plus tard le samedi deux semaines après).</p>
                <?php foreach ($erreurs as $err): ?>
                    <p class="alerte alerte-erreur"><?= e($err) ?></p>
                <?php endforeach; ?>
                <?= csrf_champ() ?>
                <div class="ligne-champs">
                    <label>Retrait au local le
                        <select name="date_debut" required>
                            <option value="">— Choisir —</option>
                            <?php foreach (array_slice($dates, 0, SEMAINES_RESERVABLES * 2) as $d): ?>
                                <option value="<?= $d ?>" <?= $debut === $d ? 'selected' : '' ?>><?= e(ucfirst(date_longue($d))) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>Retour au local le
                        <select name="date_fin" required>
                            <option value="">— Choisir —</option>
                            <?php foreach (array_slice($dates, 1) as $d): ?>
                                <option value="<?= $d ?>" <?= $fin === $d ? 'selected' : '' ?>><?= e(ucfirst(date_longue($d))) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                </div>
                <?php if ($premierEmprunt): ?>
                    <p class="carte-info">💡 Premier emprunt : <?= e(ASSO_COTISATION_INFO) ?></p>
                <?php endif; ?>
                <button class="btn">Envoyer la demande</button>
            </form>
        <?php else: ?>
            <p class="carte-info"><a href="<?= e(url('page/authentification/connexion.php')) ?>">Connecte-toi</a> ou <a href="<?= e(url('page/authentification/inscription.php')) ?>">crée un compte</a> pour réserver cet outil.</p>
        <?php endif; ?>
    </div>
</article>

<?php if ($avis): ?>
<section class="avis">
    <h2 class="titre-section">Avis des membres</h2>
    <?php foreach ($avis as $a): ?>
        <blockquote class="carte avis-item">
            <p><?= etoiles($a['note']) ?> <strong><?= $a['pseudo'] ?></strong></p>
            <?php if ($a['commentaire']): ?><p><?= nl2br($a['commentaire']) ?></p><?php endif; ?>
        </blockquote>
    <?php endforeach; ?>
</section>
<?php endif; ?>
<?php require __DIR__ . '/../../inc/footer.php'; ?>
