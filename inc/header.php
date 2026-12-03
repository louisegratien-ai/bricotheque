<?php
require_once __DIR__ . '/fonction.php';
$pageCourante = basename($_SERVER['SCRIPT_NAME']);
$dossierAdmin = basename(dirname($_SERVER['SCRIPT_NAME'])) === 'admin';
$u = user();
$nbMessages = 0; // Table messages absente (hors cahier des charges) : compteur désactivé

function lien_menu(string $chemin, string $libelle, bool $actif, string $classe = '', int $compteur = 0): string
{
    $pastille = $compteur > 0 ? ' <span class="pastille" title="Messages à traiter">' . $compteur . '</span>' : '';
    return '<a href="' . e(url($chemin)) . '" class="' . trim($classe . ($actif ? ' actif' : '')) . '">' . e($libelle) . $pastille . '</a>';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php // $titre n'est pas réechappé : il vient soit d'un texte fixe, soit de la base (déjà échappé à l'entrée) ?>
    <title><?= ($titre ?? 'Accueil') . ' – La Bricothèque' ?></title>
    <link rel="icon" href="<?= e(url('img/logo.png')) ?>">
    <link rel="stylesheet" href="<?= e(url('css/style.css')) ?>">
    <?php // CSS perso de dev de Louise (ignoré par git) : chargé seulement s'il existe ?>
    <?php if (is_file(__DIR__ . '/../css/perso-louise.css')): ?>
        <link rel="stylesheet" href="<?= e(url('css/perso-louise.css')) ?>">
    <?php endif; ?>
</head>
<body>
<header class="entete">
    <div class="conteneur entete-inner">
        <a href="<?= e(url('index.php')) ?>" class="logo">
            <img src="<?= e(url('img/logo.png')) ?>" alt="La Bricothèque – accueil">
        </a>

        <nav class="nav-principale" aria-label="Menu principal">
            <?= lien_menu('association.php', "L'Association", $pageCourante === 'association.php') ?>
            <?= lien_menu('catalogue.php', 'Catalogue', !$dossierAdmin && in_array($pageCourante, ['catalogue.php', 'outil.php'])) ?>
            <?= lien_menu('contact.php', 'Contact', $pageCourante === 'contact.php') ?>
            <?php if ($u): /* Membre connecté */ ?>
                <?= lien_menu('mes-emprunts.php', 'Mes emprunts', in_array($pageCourante, ['mes-emprunts.php', 'avis.php'])) ?>
                <?= lien_menu('profil.php', 'Mon profil', $pageCourante === 'profil.php') ?>
            <?php endif; ?>
        </nav>

        <div class="compte">
            <?php if ($u): ?>
                <span class="bonjour">Bonjour, <strong><?= e($u['pseudo']) ?></strong>
                    <?php if (est_benevole()): ?><span class="badge-benevole">Bénévole</span><?php endif; ?>
                </span>
                <form method="post" action="<?= e(url('deconnexion.php')) ?>">
                    <?= csrf_champ() ?>
                    <button class="btn btn-petit btn-contour">Déconnexion</button>
                </form>
            <?php else: ?>
                <a class="btn btn-petit btn-contour" href="<?= e(url('page/authentification/connexion.php')) ?>">Connexion</a>
                <a class="btn btn-petit" href="<?= e(url('page/authentification/inscription.php')) ?>">S'inscrire</a>
            <?php endif; ?>
        </div>
    </div>
</header>
<main class="conteneur contenu">
<?php afficher_flash(); ?>
