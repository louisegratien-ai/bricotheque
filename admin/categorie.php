<?php
session_start();
if ($_SESSION['role'] !== "benevole"){
    header('location: index.php');
    exit();
};
?>

<h2> Ajout catégorie</h2>
<form action="categorie.php" method="post">
    <label for="">
        <input type="text" name="nom">
    </label>
    <button type="submit">ajouter</button>
</form>
<?php
