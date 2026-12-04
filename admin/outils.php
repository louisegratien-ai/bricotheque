<?php
// Administration – liste des outils (F10), regroupés par catégorie, les outils retirés du catalogue en dernier.
require __DIR__ . '/../inc/fonction.php';

exiger_benevole();

// Tous les outils, même retirés : retirés en dernier, puis tri par catégorie et par nom
$outils = requete("SELECT `outils`.`id`, `outils`.`nom`, `outils`.`photo`, `outils`.`etat`, `outils`.`date_ajout`, `outils`.`retirer`, `categories`.`nom` AS `categorie`  
                            FROM `outils` 
                                INNER JOIN `categories`  
                                    ON `outils`.`categories_id` = `categories`.`id` 
                            ORDER BY `retirer`, `categorie`, `outils`.`nom` ")->fetchAll();

// Regroupement : une liste d'outils par catégorie, plus un groupe « Retirés du catalogue »
$groupes = [];
foreach ($outils as $o) {
    if (!$o['retirer']) {
        $groupes[$o['categorie']][] = $o;
    } else {
        $groupes['Retirés du catalogue'][] = $o;
    }
}
$titre = 'Outils';
require __DIR__ . '/../inc/header.php';
?>
<div class="titre-actions">
    <h1>Outils</h1>
    <a class="btn" href="<?= e(url('admin/outilForm.php')) ?>">+ Ajouter un outil</a>
</div>
<?php
if (empty($groupes)) {
    echo "<p>Aucun outil pour le moment.</p>";
} else { ?>
    <div class="tableau-scroll">
    <table class="tableau">
        <thead>
        <tr>
            <th>Photo</th>
            <th>Nom</th>
            <th>Catégorie</th>
            <th>État</th>
            <th>Ajouté le</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php
        foreach ($groupes as $categorie => $outils) {
            ?>
            <tr class="ligne-groupe">
                <th colspan="6">
                    <?= $categorie ?>
                </th>
            </tr>
            <?php
            foreach ($outils as $o){
                ?>
                <tr>
                    <td><img src="<?= photo_outil( $o['photo']) ?>" alt="<?= $o['nom'] ?>" class="miniature"></td>
                    <td><?= $o['nom'] ?></td>
                    <td><?= $o['categorie'] ?></td>
                    <td><?= $o['etat'] ?></td>
                    <td><?= date_fr($o['date_ajout']) ?></td>
                    <td class="actions">
                        <a class="btn btn-petit btn-contour" href="<?= e(url('admin/outilForm.php?id=' . $o['id'])) ?>">Modifier</a>
                        <?php if (!$o['retirer']): ?>
                            <?php // Retrait = modification de la base : formulaire en POST, jamais un simple lien ?>
                            <form method="post" action="<?= e(url('admin/retirerOutil.php')) ?>">
                                <?= csrf_champ() ?>
                                <input type="hidden" name="id" value="<?= $o['id'] ?>">
                                <button type="submit" class="btn btn-petit btn-danger">Retirer</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php
            }
            ?>
            <?php
        }

        ?>

        </tbody>
    </table>
    </div>
    <?php
}
?>


<?php
require __DIR__ . '/../inc/footer.php';