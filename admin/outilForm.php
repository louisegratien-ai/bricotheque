<?php
require __DIR__ . '/../inc/fonction.php';

exiger_benevole();

// L'id sert de value aux options de la liste déroulante, le nom de texte affiché
$categorie = requete("SELECT `id`, `nom` FROM `categories` ORDER BY `nom`")->fetchAll();



$titre = 'Ajouter un outil';
require __DIR__ . '/../inc/header.php';
?>
<h1>Ajouter un outil</h1>

<p><a href="<?= e(url('admin/outils.php')) ?>">← Retour à la liste</a></p>

<!-- enctype obligatoire pour envoyer un fichier : sans lui, $_FILES reste vide -->
<form method="post" action="outilForm.php" enctype="multipart/form-data">
    <?= csrf_champ() ?>

    <div class="champ">
        <label for="nom">Nom de l'outil</label>
        <input type="text" id="nom" name="nom">
    </div>

    <div class="champ">
        <label for="description">Description</label>
        <textarea id="description" name="description"></textarea>
    </div>

    <div class="champ">
        <label for="categorie">Catégorie</label>
        <select id="categorie" name="categorie">
            <option value="">-- Choisir une catégorie --</option>
            <?php foreach ($categorie as $c): ?>
                <option value="<?= $c['id'] ?>"><?= $c['nom'] ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="champ">
        <label for="etat">État</label>
        <select id="etat" name="etat">
            <option value="">-- Choisir un état --</option>
            <?php foreach (ETAT_AUTORISE as $etat): ?>
                <option value="<?= $etat ?>"><?= ucfirst($etat) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="champ">
        <label for="photo">Photo (JPG, PNG ou WebP, 2 Mo maximum)</label>
        <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp">
    </div>

    <button type="submit" class="btn">Ajouter l'outil</button>
</form>

<?php
require __DIR__ . '/../inc/footer.php';
