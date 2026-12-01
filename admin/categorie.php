<?php
require __DIR__ . '/../inc/fonction.php';

// F9 : page réservée aux bénévoles, vérifié côté serveur
exiger_benevole();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Refuse les requêtes qui ne viennent pas d'un formulaire du site (jeton CSRF)
    verifier_post();


}

$titre = 'Catégories';
require __DIR__ . '/../inc/header.php';
?>
<h1>Ajout catégorie</h1>

<form action="categorie.php" method="post">
    <?= csrf_champ() ?>
    <label for="nom">Nom de la catégorie</label>
    <input type="text" id="nom" name="nom">
    <button type="submit" class="btn">Ajouter</button>
</form>

<?php require __DIR__ . '/../inc/footer.php'; ?>
