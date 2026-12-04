<?php
// Administration – formulaire d'un outil (F10). Sans id : ajout d'un outil avec sa photo (RG10).
// Avec ?id= dans l'adresse : chargement de l'outil à modifier.
require __DIR__ . '/../inc/fonction.php';

exiger_benevole();

$id = (int)($_GET['id'] ?? 0);
if ($id !== 0){
    $outils = requete('SELECT `nom`, `description`, `etat`, `categories_id`, `photo` FROM `outils` WHERE `id` = (?)', [$id])->fetch();
    if (!$outils) {
        flash("cet outil n'existe pas", 'erreur');
        redirect(url('admin/outils.php'));
    }

}


$categorie = requete("SELECT `id`, `nom` FROM `categories` ORDER BY `nom`")->fetchAll();
$erreurs = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    verifier_post();
    $nom = trim(e($_POST['nom'] ?? ''));
    $description = trim(e($_POST['description'] ?? ''));
    $categorieId = trim(e($_POST['categorie'] ?? ''));
    // La catégorie et l'état doivent faire partie des valeurs existantes : une liste déroulante se trafique
    $categorieIdExiste = array_column($categorie, 'id');
    $etat = trim(e($_POST['etat'] ?? ''));
    if ($nom === '') {
        $erreurs['nom'] = 'le nom est obligatoire';
    }
    if ($description === '') {
        $erreurs['description'] = 'la description est obligatoire';
    }
    if ($categorieId === '') {
        $erreurs['categorie'] = 'une catégorie est obligatoire';
    } elseif (!in_array($categorieId, $categorieIdExiste)) {
        $erreurs['categorie'] = 'la categorie doit correspondre a une existante';
    }
    if ($etat === '') {
        $erreurs['etat'] = "l'etat est obligatoire";
    } elseif (!in_array($etat, ETAT_AUTORISE)) {
        $erreurs['etat'] = "l'etat doit correspondre a un existant";
    }
    // Photo traitée seulement si le reste est valide, pour ne pas garder de fichier inutile
    if (empty($erreurs)) {
        $fichier = $_FILES['photo'] ?? '';
        if ($fichier !== '') {
            $erreursPhoto = null;
            $photo = enregistrer_photo($fichier, $erreursPhoto);
            if ($erreursPhoto !== null) {
                $erreurs['photo'] = $erreursPhoto;
            } elseif ($photo === null) {
                $erreurs['photo'] = 'la photo est obligatoire';
            }
        } else {
            $erreurs['photo'] = 'ne pas touché a la photo';
        }
        if (empty($erreurs)) {
            requete('INSERT INTO `outils` (nom, photo, description, etat, date_ajout, categories_id) VALUES (?,?,?,?,?,?)',
                    ([$nom, $photo, $description, $etat, date('Y-m-d'), $categorieId]));
            flash("l'outil $nom a bien été ajouté");
            redirect(url('admin/outils.php'));

        }
    }
}

$titre = 'Ajouter un outil';
require __DIR__ . '/../inc/header.php';
?>
    <h1>Ajouter un outil</h1>

    <p><a href="<?= e(url('admin/outils.php')) ?>">← Retour à la liste</a></p>

    <form method="post" action="outilForm.php" enctype="multipart/form-data">
        <?= csrf_champ() ?>

        <div class="champ">
            <label for="nom">Nom de l'outil</label>
            <input type="text" id="nom" name="nom" value="<?= $nom ?? '' ?>"
                   class="<?= classe_champ($erreurs, 'nom') ?>">
            <?= erreur_champ($erreurs, 'nom') ?>
        </div>

        <div class="champ">
            <label for="description">Description</label>
            <!-- Pas d'attribut value pour un textarea : le texte se met entre les balises (sans espace autour) -->
            <textarea id="description" name="description"
                      class="<?= classe_champ($erreurs, 'description') ?>"><?= $description ?? '' ?></textarea>
            <?= erreur_champ($erreurs, 'description') ?>
        </div>

        <div class="champ">
            <label for="categorie">Catégorie</label>
            <select id="categorie" name="categorie" class="<?= classe_champ($erreurs, 'categorie') ?>">
                <option value="">-- Choisir une catégorie --</option>
                <?php foreach ($categorie as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $c['id'] == ($categorieId ?? '') ? 'selected' : '' ?>><?= $c['nom'] ?></option>
                <?php endforeach; ?>
            </select>
            <?= erreur_champ($erreurs, 'categorie') ?>
        </div>

        <div class="champ">
            <label for="etat">État</label>
            <select id="etat" name="etat" class="<?= classe_champ($erreurs, 'etat') ?>">
                <option value="">-- Choisir un état --</option>
                <?php foreach (ETAT_AUTORISE as $etatPossible): ?>
                    <option value="<?= $etatPossible ?>" <?= $etatPossible === ($etat ?? '') ? 'selected' : '' ?>><?= ucfirst($etatPossible) ?></option>
                <?php endforeach; ?>
            </select>
            <?= erreur_champ($erreurs, 'etat') ?>
        </div>

        <div class="champ">
            <label for="photo">Photo (JPG, PNG ou WebP, 2 Mo maximum)</label>
            <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp"
                   class="<?= classe_champ($erreurs, 'photo') ?>">
            <?= erreur_champ($erreurs, 'photo') ?>
        </div>

        <button type="submit" class="btn">Ajouter l'outil</button>
    </form>

<?php
require __DIR__ . '/../inc/footer.php';
