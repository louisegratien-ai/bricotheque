<?php
// Administration – catégories : ajout d'une catégorie et liste des catégories existantes.
require __DIR__ . '/../inc/fonction.php';

// F9 : page réservée aux bénévoles, vérifiée côté serveur
exiger_benevole();
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Refuse les requêtes qui ne viennent pas d'un formulaire du site (jeton CSRF)
    verifier_post();

    $nomPost = trim(e($_POST['nom'] ?? '')) ;
    if ($nomPost === ''){
        $erreurs['nom'] = 'Le nom de la catégorie est obligatoire.';
    }elseif (mb_strlen($nomPost) > 255){
        $erreurs['nom'] = 'Le nom ne doit pas dépasser 255 caractères.';
    }elseif (requete('SELECT COUNT(*) FROM `categories` WHERE `nom` = ?', [$nomPost])->fetchColumn()>0){
        $erreurs['nom'] = 'Cette catégorie existe déjà.';
    }
    if (empty($erreurs)){
        requete('INSERT INTO `categories`(`nom`) VALUES (?)', [$nomPost]);
        flash('La catégorie « ' . $nomPost . ' » a bien été ajoutée.');
        redirect('categorie.php');
    }
}

$titre = 'Catégories';
require __DIR__ . '/../inc/header.php';
?>
<h1>Catégories</h1>

<?php // Deux colonnes comme le reste de l'administration : la liste à gauche, le formulaire d'ajout à droite ?>
<div class="deux-colonnes">
    <section class="carte">
        <h2>Catégories existantes</h2>
        <?php
        $categorie = requete("SELECT `nom` FROM `categories` ORDER BY `nom`")->fetchAll();
        ?>
        <ul>
            <?php
            foreach ($categorie as $c){?>
               <li>
                   <?=$c['nom'] ; ?>
               </li>
            <?php
            };
            ?>
        </ul>
    </section>

    <section class="carte">
        <h2>Ajouter une catégorie</h2>
        <form action="categorie.php" method="post">
            <?= csrf_champ() ?>
            <div class="champ">
                <label for="nom">Nom de la catégorie</label>
                <input type="text" id="nom" name="nom" value="<?= ($nomPost ?? '') ?>" class="<?= classe_champ($erreurs, 'nom') ?>">
                <?= erreur_champ($erreurs, 'nom') ?>
            </div>
            <button type="submit" class="btn btn-large">Ajouter</button>
        </form>
    </section>
</div>

<?php require __DIR__ . '/../inc/footer.php'; ?>
