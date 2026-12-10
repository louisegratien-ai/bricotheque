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




<?php
require __DIR__ . '/../inc/footer.php';
