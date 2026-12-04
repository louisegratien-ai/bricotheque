<?php
// Administration – catégories : ajout d'une catégorie et liste des catégories existantes.
require __DIR__ . '/../inc/fonction.php';

// F9 : page réservée aux bénévoles, vérifié côté serveur
exiger_benevole();
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Refuse les requêtes qui ne viennent pas d'un formulaire du site (jeton CSRF)
    verifier_post();

    $nomPost = trim(e($_POST['nom'] ?? '')) ;
    if ($nomPost === ''){
        $erreurs['nom'] = 'le nom ne peux pas etre vide';
    }elseif (requete('SELECT COUNT(*) FROM `categories` WHERE `nom` = ?', [$nomPost])->fetchColumn()>0){
        $erreurs['nom'] = 'cette catégorie existe déjà';
    }
    if (empty($erreurs)){
        requete('INSERT INTO `categories`(`nom`) VALUES (?)', [$nomPost]);
        flash('catégorie ajouté');
        redirect('categorie.php');
    }
}

$titre = 'Catégories';
require __DIR__ . '/../inc/header.php';
?>
<h1>catégorie</h1>

<h2> ajout catégorie</h2>
<form action="categorie.php" method="post">
    <?= csrf_champ() ?>
    <div class="champ">
        <label for="nom">Nom de la catégorie</label>
        <input type="text" id="nom" name="nom" value="<?= ($nomPost ?? '') ?>" class="<?= classe_champ($erreurs, 'nom') ?>">
        <?= erreur_champ($erreurs, 'nom') ?>
    </div>
    <button type="submit" class="btn">Ajouter</button>
</form>

<h2>catégories actuel</h2>
<?php
$categorie = requete("SELECT `nom` FROM `categories`")->fetchAll();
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

<?php require __DIR__ . '/../inc/footer.php'; ?>
