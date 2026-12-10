<?php
require __DIR__ . '/../inc/fonction.php';

exiger_benevole();
$erreurs = [];

$membres = requete("SELECT `id`, `pseudo` FROM `membres` ORDER BY `pseudo`") ->fetchAll();
if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $membrePost = (int) trim(e($_POST["membre"] ?? 0));
    $annee = (int) trim(e($_POST["annee"] ?? 0));
    // Virgule française acceptée : « 12,50 » devient « 12.50 », le format attendu par PHP et MySQL
    $montant = str_replace(',', '.', trim(e($_POST['montant'] ?? '')));
    $date = trim(e($_POST["date"] ?? ''));
    $moyenPost = trim(e($_POST['moyen'] ?? ''));
    $idExist = array_column($membres, 'id');


    if ($membrePost === 0){
        $erreurs['membre'] = "Choisis un membre.";
    }elseif (!in_array($membrePost, $idExist)){
        $erreurs['membre'] = "Ce membre n'existe pas.";
    }

    if ($annee === 0 ){
        $erreurs['annee'] = "Indique l'année de la cotisation.";
    }elseif ($annee < ((int) date("Y"))){
        $erreurs['annee'] = "L'année ne peut pas être avant l'année en cours.";
    }elseif ($annee > (((int) date("Y")) + 3 )){
        $erreurs['annee'] = "Choisis une année moins éloignée (3 ans au maximum).";
    }

    if ($montant === ''){
        $erreurs['montant'] = "Indique le montant payé.";
    }elseif (!is_numeric($montant)){
        $erreurs['montant'] = "Le montant doit être un nombre (exemple : 15 ou 12.50).";
    }elseif ($montant < 0){
        $erreurs['montant'] = "Le montant ne peut pas être négatif.";
    }elseif ($montant > COTISATION){
        $erreurs['montant'] = "Le montant ne peut pas dépasser la cotisation (" . COTISATION . " €).";
    }

    if ($date === ''){
        $erreurs['date'] = "Indique la date du paiement.";
    }else{
        $dateVerif = DateTime::createFromFormat('!Y-m-d', $date);
        if ( !$dateVerif || $dateVerif -> format('Y-m-d') !== $date ){
           $erreurs['date'] = 'Choisis une date valide.';
        } elseif ($date > date('Y-m-d')) {
            $erreurs['date'] = "La date ne peut pas être dans le futur.";
        }
    }


    if ($moyenPost === ''){
        $erreurs['moyen'] = "Choisis un moyen de paiement." ;
    } elseif (!array_key_exists($moyenPost, MOYEN_PAIEMENT)) {
        $erreurs['moyen'] = "Ce moyen de paiement n'existe pas.";
    }
    // Une seule cotisation par membre et par année (vérifié seulement si le membre et l'année sont valides)
    if (empty($erreurs['membre']) && empty($erreurs['annee'])) {
        $existe = requete("SELECT `membres_id`, `annee` FROM `adhesions` WHERE `membres_id` = ? AND `annee` = ?", [$membrePost, $annee]) ->fetch();
        if ($existe){
            $erreurs['annee'] = "Ce membre a déjà payé sa cotisation $annee.";
        }
    }

    if (empty($erreurs)){
        requete("INSERT INTO `adhesions` (annee, montant, moyen, membres_id, date_paiement) VALUES (?,?,?,?,?)", [$annee, $montant, $moyenPost, $membrePost, $date]);
        flash("La cotisation $annee de ce membre a bien été enregistrée.");
        redirect(url('admin/adhesion.php'));
    }
}

// Cotisations de l'année en cours, de la plus récente à la plus ancienne (jointure pour avoir le pseudo du membre)
$anneeEnCours = (int) date('Y');
$cotisations = requete("SELECT a.`montant`, a.`moyen`, a.`date_paiement`, m.`pseudo`
                        FROM `adhesions` a
                        JOIN `membres` m ON m.`id` = a.`membres_id`
                        WHERE a.`annee` = ?
                        ORDER BY a.`date_paiement` DESC, a.`id` DESC", [$anneeEnCours])->fetchAll();

// Membres pas à jour : ceux qui n'ont aucune cotisation pour l'année en cours.
// LEFT JOIN garde aussi les membres sans cotisation (les colonnes de adhesions valent alors NULL).
// La condition sur l'année est dans le ON et pas dans le WHERE : dans le WHERE, elle éliminerait
// justement les lignes à NULL, c'est-à-dire les membres qu'on cherche.
$pasAJour = requete("SELECT m.`pseudo`, m.`email`, m.`date_inscription`
                     FROM `membres` m
                     LEFT JOIN `adhesions` a ON a.`membres_id` = m.`id` AND a.`annee` = ?
                     WHERE a.`id` IS NULL
                     ORDER BY m.`pseudo`", [$anneeEnCours])->fetchAll();

$titre = 'Adhésion';
require __DIR__ . '/../inc/header.php';
?>
<section class="carte formulaire formulaire-large">
    <h1><?= $titre ?></h1>
    <?php if ($erreurs): ?>
        <p class="alerte alerte-erreur" role="alert">Le formulaire contient des erreurs. Corrige les champs indiqués en rouge.</p>
    <?php endif; ?>
    <form method="post" action="<?=e(url('admin/adhesion.php'))?>">
        <?= csrf_champ() ?>

        <div class="champ">
            <label for="membre">Membre</label>
            <select name="membre" id="membre" class="<?= classe_champ($erreurs, 'membre') ?>">
                <option value="">-- Choisir un membre --</option>
                <?php foreach ($membres as $m): ?>
                    <option value="<?= $m['id'] ?>" <?= $m['id'] == ($membrePost ?? 0) ? 'selected' : '' ?>><?= $m['pseudo'] ?></option>
                <?php endforeach;?>
            </select>
            <?= erreur_champ($erreurs, 'membre') ?>
        </div>
        <div class="champ">
            <label for="annee"> Année </label>
            <input type="number" name="annee" id="annee" value="<?= !empty($annee) ? $annee : date("Y") ?>"  class="<?= classe_champ($erreurs, 'annee') ?>">
            <?= erreur_champ($erreurs, 'annee') ?>
        </div>
        <div class="champ">
            <label for="montant">Prix payé</label>
        <input type="number" step="0.01" name="montant" id="montant" min="0" value="<?= $montant ?? COTISATION ?>"  class="<?= classe_champ($erreurs, 'montant') ?>">
            <?= erreur_champ($erreurs, 'montant') ?>
        </div>
        <div class="champ">
            <label for="date">Date du paiement</label>
            <input type="date" name="date" id="date" max="<?= date("Y-m-d")?>" value="<?= $date ?? date("Y-m-d") ?>"  class="<?= classe_champ($erreurs, 'date') ?>">
            <?= erreur_champ($erreurs, 'date') ?>
        </div>
        <div class="champ">
            <label for="moyen"> Moyen de paiement</label>
            <select name="moyen" id="moyen"  class="<?= classe_champ($erreurs, 'moyen') ?>">
                <option value="">-- Choisir un moyen --</option>
                <?php foreach (MOYEN_PAIEMENT as $moyen => $libelle): ?>
                    <option value="<?= $moyen ?>" <?= $moyen === ($moyenPost ?? '') ? 'selected' : '' ?>><?= $libelle ?></option>
                <?php endforeach;?>
            </select>
            <?= erreur_champ($erreurs, 'moyen') ?>
        </div>
        <button type="submit" class="btn btn-large">Enregistrer le paiement</button>

    </form>


</section>

<section class="bloc-espace">
    <h2>Cotisations <?= $anneeEnCours ?> (<?= count($cotisations) ?>)</h2>
    <?php if (empty($cotisations)): ?>
        <p>Aucune cotisation enregistrée pour <?= $anneeEnCours ?>.</p>
    <?php else: ?>
        <div class="tableau-scroll">
            <table class="tableau">
                <thead>
                <tr>
                    <th>Membre</th>
                    <th>Montant</th>
                    <th>Date du paiement</th>
                    <th>Moyen de paiement</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($cotisations as $c): ?>
                    <tr>
                        <td><?= $c['pseudo'] ?></td>
                        <?php // Montant à la française : 15,00 € ?>
                        <td><?= number_format($c['montant'], 2, ',', ' ') ?> €</td>
                        <td><?= date_fr($c['date_paiement']) ?></td>
                        <td><?= MOYEN_PAIEMENT[$c['moyen']] ?? $c['moyen'] ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<section class="bloc-espace">
    <h2>Membres pas à jour en <?= $anneeEnCours ?> (<?= count($pasAJour) ?>)</h2>
    <?php if (empty($pasAJour)): ?>
        <p>Tous les membres sont à jour de leur cotisation <?= $anneeEnCours ?>.</p>
    <?php else: ?>
        <p class="aide">Ils peuvent se connecter et consulter le catalogue, mais pas réserver tant que leur cotisation n'est pas réglée.</p>
        <div class="tableau-scroll">
            <table class="tableau">
                <thead>
                <tr>
                    <th>Membre</th>
                    <th>E-mail</th>
                    <th>Inscrit le</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($pasAJour as $m): ?>
                    <tr>
                        <td><?= $m['pseudo'] ?></td>
                        <td><a href="mailto:<?= $m['email'] ?>"><?= $m['email'] ?></a></td>
                        <td><?= $m['date_inscription'] ? date_fr($m['date_inscription']) : '—' ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>






<?php
require __DIR__ . '/../inc/footer.php';
