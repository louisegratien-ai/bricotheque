<?php
require __DIR__ . '/../inc/fonction.php';

exiger_benevole();
$erreurs = [];

$membres = requete("SELECT `id`, `pseudo` FROM `membres` ORDER BY `pseudo`") ->fetchAll();
if ($_SERVER["REQUEST_METHOD"] == "POST"){
    var_dump($_POST);
}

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
                    <option value="<?= $m['id'] ?>"> <?=$m['pseudo']?> </option>
                <?php endforeach;?>
            </select>
            <?= erreur_champ($erreurs, 'membre') ?>
        </div>
        <div class="champ">
            <label for="annee"> Année </label>
            <input type="number" name="annee" id="annee" value="<?= date("Y")?>"  class="<?= classe_champ($erreurs, 'annee') ?>">
            <?= erreur_champ($erreurs, 'annee') ?>
        </div>
        <div class="champ">
            <label for="montant">Prix payé</label>
        <input type="number" step="0.01" name="montant" id="montant" min="0" value="<?= COTISATION ?>"  class="<?= classe_champ($erreurs, 'montant') ?>">
            <?= erreur_champ($erreurs, 'montant') ?>
        </div>
        <div class="champ">
            <label for="date">Date du paiement</label>
            <input type="date" name="date" id="date" max="<?= date("Y-m-d")?>" value="<?= date("Y-m-d")?>"  class="<?= classe_champ($erreurs, 'date') ?>">
            <?= erreur_champ($erreurs, 'date') ?>
        </div>
        <div class="champ">
            <label for="moyen"> Moyen de paiement</label>
            <select name="moyen" id="moyen"  class="<?= classe_champ($erreurs, 'moyen') ?>">
                <option value="">-- Choisir un moyen --</option>
                <?php foreach (MOYEN_PAIEMENT as $moyen => $libelle): ?>
                    <option value="<?= $moyen ?>"><?= $libelle ?></option>
                <?php endforeach;?>
            </select>
            <?= erreur_champ($erreurs, 'moyen') ?>
        </div>
        <button type="submit" class="btn btn-large">
            envoyer
        </button>

    </form>


</section>






<?php
require __DIR__ . '/../inc/footer.php';
