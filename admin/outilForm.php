<?php
// Administration – formulaire d'un outil (F10). Sans id : ajout d'un outil avec sa photo (RG10).
// Avec ?id= dans l'adresse : modification de l'outil (photo facultative : sans nouvelle photo, on garde l'ancienne).
require __DIR__ . '/../inc/fonction.php';

exiger_benevole();

$id = (int)($_GET['id'] ?? 0);
// Mode modification si un id est passé dans l'adresse, sinon mode ajout
$modification = $id !== 0;
if ($modification){
    $outils = requete('SELECT `nom`, `description`, `etat`, `categories_id`, `photo` FROM `outils` WHERE `id` = (?)', [$id])->fetch();
    if (!$outils) {
        flash("Cet outil n'existe pas.", 'erreur');
        redirect(url('admin/outils.php'));
    }
    // Formulaire prérempli avec les valeurs actuelles (déjà échappées en base).
    // À l'envoi, le bloc POST les remplace par les valeurs tapées.
    $nom = $outils['nom'];
    $description = $outils['description'];
    $categorieId = $outils['categories_id'];
    $etat = $outils['etat'];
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
        $erreurs['nom'] = 'Le nom est obligatoire.';
    } elseif (mb_strlen($nom) > 255) {
        $erreurs['nom'] = 'Le nom ne doit pas dépasser 255 caractères.';
    }
    if ($description === '') {
        $erreurs['description'] = 'La description est obligatoire.';
    }
    if ($categorieId === '') {
        $erreurs['categorie'] = 'La catégorie est obligatoire.';
    } elseif (!in_array($categorieId, $categorieIdExiste)) {
        $erreurs['categorie'] = "La catégorie choisie n'existe pas.";
    }
    if ($etat === '') {
        $erreurs['etat'] = "L'état est obligatoire.";
    } elseif (!in_array($etat, ETAT_AUTORISE)) {
        $erreurs['etat'] = "L'état choisi n'existe pas.";
    }
    // Photo traitée seulement si le reste est valide, pour ne pas garder de fichier inutile
    if (empty($erreurs)) {
        $fichier = $_FILES['photo'] ?? '';
        if ($fichier !== '') {
            $erreursPhoto = null;
            $photo = enregistrer_photo($fichier, $erreursPhoto);
            if ($erreursPhoto !== null) {
                $erreurs['photo'] = $erreursPhoto;
            } elseif ($photo === null && !$modification) {
                // Photo obligatoire à l'ajout seulement : en modification, pas de nouvelle photo = on garde l'ancienne
                $erreurs['photo'] = 'La photo est obligatoire.';
            }
        } else {
            $erreurs['photo'] = "La photo n'a pas été reçue, réessaie.";
        }
        if (empty($erreurs)) {
            if ($modification) {
                if ($photo !== null) {
                    // Nouvelle photo : l'ancienne est supprimée du dossier uploads,
                    // sauf si un autre outil utilise le même fichier (ex. image de test commune)
                    $photoPartagee = requete('SELECT COUNT(*) FROM `outils` WHERE `photo` = ? AND `id` <> ?', [$outils['photo'], $id])->fetchColumn() > 0;
                    if (!$photoPartagee) {
                        supprimer_photo($outils['photo']);
                    }
                } else {
                    // Pas de nouvelle photo : on garde l'ancienne
                    $photo = $outils['photo'];
                }
                // La date d'ajout et le statut « retiré » ne changent pas
                requete('UPDATE `outils` SET nom = ?, photo = ?, description = ?, etat = ?, categories_id = ? WHERE id = ?',
                        [$nom, $photo, $description, $etat, $categorieId, $id]);
                flash("L'outil « $nom » a bien été modifié.");
            } else {
                requete('INSERT INTO `outils` (nom, photo, description, etat, date_ajout, categories_id) VALUES (?,?,?,?,?,?)',
                        ([$nom, $photo, $description, $etat, date('Y-m-d'), $categorieId]));
                flash("L'outil « $nom » a bien été ajouté.");
            }
            redirect(url('admin/outils.php'));
        }
    }
}

$titre = $modification ? 'Modifier un outil' : 'Ajouter un outil';
require __DIR__ . '/../inc/header.php';
?>
<p><a href="<?= e(url('admin/outils.php')) ?>" class="retour">← Retour à la liste</a></p>

<section class="carte formulaire formulaire-large">
    <h1><?= $titre ?></h1>

    <?php if ($erreurs): ?>
        <p class="alerte alerte-erreur" role="alert">Le formulaire contient des erreurs. Corrige les champs indiqués en rouge.</p>
    <?php endif; ?>

    <?php // En modification, l'id reste dans l'adresse d'envoi, sinon la page repasserait en mode ajout ?>
    <form method="post" action="<?= e(url('admin/outilForm.php' . ($modification ? '?id=' . $id : ''))) ?>" enctype="multipart/form-data">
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
            <textarea id="description" name="description" rows="5"
                      class="<?= classe_champ($erreurs, 'description') ?>"><?= $description ?? '' ?></textarea>
            <?= erreur_champ($erreurs, 'description') ?>
        </div>

        <?php // Catégorie et état côte à côte (l'un sous l'autre sur mobile) ?>
        <div class="ligne-champs">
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
        </div>

        <div class="champ">
            <label for="photo">Photo <small>(JPG, PNG ou WebP, 2 Mo maximum<?= $modification ? ' – laisser vide pour garder la photo actuelle' : '' ?>)</small></label>
            <?php if ($modification): ?>
                <img src="<?= e(photo_outil($outils['photo'])) ?>" alt="Photo actuelle" class="apercu-photo">
            <?php endif; ?>
            <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp"
                   class="<?= classe_champ($erreurs, 'photo') ?>">
            <?= erreur_champ($erreurs, 'photo') ?>
        </div>

        <button type="submit" class="btn btn-large"><?= $modification ? 'Enregistrer les modifications' : "Ajouter l'outil" ?></button>
    </form>
</section>

<?php
require __DIR__ . '/../inc/footer.php';
