<?php
// Catalogue (F2) : outils au catalogue avec photo, nom, catégorie et disponibilité.
// Filtre par catégorie (F2), recherche par nom (O1) et pagination par 8 outils (O2).
require __DIR__ . '/../../inc/fonction.php';
$titre = 'Catalogue';

$categories = db()->query('SELECT * FROM categories ORDER BY nom')->fetchAll();
$catId = filter_input(INPUT_GET, 'cat', FILTER_VALIDATE_INT) ?: null;
// Recherche : texte brut pour reconstruire les liens, version échappée
// (méthode du projet) pour la requête et l'affichage
$recherche = trim($_GET['q'] ?? '');
$q     = e($recherche);
$page  = max(1, (int) ($_GET['page'] ?? 1));


// Conditions ajoutées à la requête selon le filtre et la recherche (valeurs passées en paramètres)
$conditions = '';
$params = [];
if ($catId) {
    $conditions .= ' AND o.categories_id = ?';
    $params[] = $catId;
}
if ($q !== '') {
    $conditions .= ' AND o.nom LIKE ?';
    $params[] = '%' . $q . '%';
}


// Nombre total d'outils trouvés, pour calculer le nombre de pages
$total   = (int) requete('SELECT COUNT(*) FROM outils o WHERE o.retirer = 0' . $conditions, $params)->fetchColumn();
$nbPages = max(1, (int) ceil($total / OUTILS_PAR_PAGE));
$page    = min($page, $nbPages);
$offset  = ($page - 1) * OUTILS_PAR_PAGE;

$outils = requete(sql_outils() . $conditions . ' ORDER BY o.nom LIMIT ' . OUTILS_PAR_PAGE . ' OFFSET ' . $offset, $params)->fetchAll();


// Paramètres à garder dans les liens de pagination
$garder = array_filter(['cat' => $catId, 'q' => $recherche]);

// Description adaptée à la catégorie affichée
$nomsCategories = array_column($categories, 'nom', 'id');
$nomCategorie = $catId ? ($nomsCategories[$catId] ?? '') : '';
$metaDescription = $nomCategorie !== ''
    ? "Outils « $nomCategorie » à emprunter à La Bricothèque, à Rouen : photos, état, disponibilité et réservation en ligne."
    : 'Catalogue de La Bricothèque : outils de bricolage et de jardinage à emprunter à Rouen, avec leur disponibilité et la réservation en ligne.';

require __DIR__ . '/../../inc/header.php';
?>
<h1>Catalogue des outils</h1>

<form method="get" class="recherche" role="search">
    <?php if ($catId): ?><input type="hidden" name="cat" value="<?= $catId ?>"><?php endif; ?>
    <label for="q" class="visuellement-cache">Rechercher un outil</label>
    <input type="search" id="q" name="q" value="<?= $q ?>" placeholder="Rechercher un outil (ex. : perceuse)">
    <button class="btn">Rechercher</button>
    <?php if ($q !== ''): ?>
        <a href="?<?= e(http_build_query(array_filter(['cat' => $catId]))) ?>" class="btn btn-contour">Effacer</a>
    <?php endif; ?>
</form>

<nav class="filtres" aria-label="Filtrer par catégorie">
    <a href="?<?= e(http_build_query(array_filter(['q' => $recherche]))) ?>" class="<?= !$catId ? 'actif' : '' ?>">Toutes</a>
    <?php foreach ($categories as $c): ?>
        <a href="?<?= e(http_build_query(array_filter(['cat' => $c['id'], 'q' => $recherche]))) ?>"
           class="<?= $catId === (int) $c['id'] ? 'actif' : '' ?>"><?= $c['nom'] ?></a>
    <?php endforeach; ?>
</nav>

<?php if ($outils): ?>
    <p class="compteur"><?= $total ?> outil<?= $total > 1 ? 's' : '' ?><?= $q !== '' ? ' pour « ' . $q . ' »' : '' ?></p>
    <div class="grille-outils">
        <?php foreach ($outils as $outil) { require __DIR__ . '/../../inc/carte-outil.php'; } ?>
    </div>
    <?= pagination($page, $nbPages, $garder) ?>
<?php else: ?>
    <p class="carte message-centre">Aucun outil ne correspond à ta recherche.</p>
<?php endif; ?>
<?php require __DIR__ . '/../../inc/footer.php'; ?>
