<?php
// En-tête commun à toutes les pages : <head>, logo, menu (public ou gestion), compte et bascule de thème.
// Avant de l'inclure, la page définit $titre (titre de l'onglet) et $metaDescription (résumé pour les moteurs de recherche).
require_once __DIR__ . '/fonction.php';
require_once __DIR__ . '/icones.php';
$theme = theme_actuel();
$pageCourante = basename($_SERVER['SCRIPT_NAME']);
// Mode gestion = pages du dossier admin/
$dossierAdmin = basename(dirname($_SERVER['SCRIPT_NAME'])) === 'admin';
$u = user();
// Un bénévole est un membre (colonne est_benevole) : pas de compte ni de connexion à part
$benevole = est_benevole();
// Mode gestion seulement pour un bénévole dans admin/ : pour les autres, la page 404 de l'admin
// doit être identique à n'importe quelle page introuvable (pas de bandeau, pas de « Gestion » dans le titre)
$modeGestion = $dossierAdmin && $benevole;
$nbMessages = $benevole ? nb_messages_a_traiter() : 0;

// Lien du menu : classe « actif » sur la page en cours, pastille éventuelle (messages à traiter).
function lien_menu(string $chemin, string $libelle, bool $actif, string $classe = '', int $compteur = 0): string
{
    $pastille = $compteur > 0 ? ' <span class="pastille" title="Messages à traiter">' . $compteur . '</span>' : '';
    return '<a href="' . e(url($chemin)) . '" class="' . trim($classe . ($actif ? ' actif' : '')) . '">' . e($libelle) . $pastille . '</a>';
}
?>
<!DOCTYPE html>
<html lang="fr" data-theme="<?= $theme ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if ($modeGestion): ?><meta name="robots" content="noindex, nofollow"><?php endif; ?>
    <?php // $titre n'est pas réechappé : il vient soit d'un texte fixe, soit de la base (déjà échappé à l'entrée) ?>
    <title><?= ($titre ?? 'Accueil') . ($modeGestion ? ' – Gestion' : '') . ' – La Bricothèque' ?></title>
    <?php // Description propre à chaque page, ou texte général si la page n'en définit pas (admin, page 404...) ?>
    <meta name="description" content="<?= meta_description($metaDescription ?? "La Bricothèque, association de prêt d'outils à Rouen : catalogue en ligne, réservation et suivi des emprunts.") ?>">
    <link rel="icon" href="<?= e(url('img/logo.png')) ?>">
    <link rel="stylesheet" href="<?= e(url('css/style.css')) ?>">
</head>
<body class="<?= $modeGestion ? 'gestion' : '' ?>">
<?php if ($modeGestion): ?>
    <div class="bandeau-gestion"><div class="conteneur">🔧 Mode gestion – espace des bénévoles</div></div>
<?php endif; ?>
<header class="entete">
    <div class="conteneur entete-inner">
        <a href="<?= e(url($modeGestion ? 'admin/index.php' : 'index.php')) ?>" class="logo">
            <img src="<?= e(url('img/logo.png')) ?>" alt="La Bricothèque – accueil">
        </a>

        <?php if ($modeGestion): ?>
            <nav class="nav-principale" aria-label="Menu de gestion">
                <?php // Double vérification : ces liens ne s'affichent qu'aux bénévoles ?>
                <?php if ($benevole): ?>
                    <?= lien_menu('admin/index.php', 'Accueil', $pageCourante === 'index.php') ?>
                    <?= lien_menu('admin/emprunts.php', 'Emprunts', $pageCourante === 'emprunts.php') ?>
                    <?= lien_menu('admin/outils.php', 'Outils', in_array($pageCourante, ['outils.php', 'outilForm.php'])) ?>
                    <?= lien_menu('admin/categorie.php', 'Catégories', $pageCourante === 'categorie.php') ?>
                    <?= lien_menu('admin/membres.php', 'Membres', $pageCourante === 'membres.php') ?>
                    <?= lien_menu('admin/adhesion.php', 'Adhésion', $pageCourante === 'adhesion.php') ?>
                    <?= lien_menu('admin/messages.php', 'Messages', $pageCourante === 'messages.php', '', $nbMessages) ?>
                <?php endif; ?>
            </nav>
        <?php else: ?>
            <nav class="nav-principale" aria-label="Menu principal">
                <?= lien_menu('page/association/association.php', "L'association", $pageCourante === 'association.php') ?>
                <?= lien_menu('page/catalogue/catalogue.php', 'Catalogue', in_array($pageCourante, ['catalogue.php', 'outil.php'])) ?>
                <?= lien_menu('page/association/contact.php', 'Contact', $pageCourante === 'contact.php') ?>
                <?php if ($u): ?>
                    <?= lien_menu('page/membre/mes-emprunts.php', 'Mes emprunts', in_array($pageCourante, ['mes-emprunts.php', 'avis.php'])) ?>
                    <?= lien_menu('page/membre/profil.php', 'Mon profil', $pageCourante === 'profil.php') ?>
                <?php endif; ?>
            </nav>
        <?php endif; ?>

        <div class="compte">
            <?php // Bascule clair / sombre : un formulaire POST vers theme.php, sans JavaScript ?>
            <form method="post" action="<?= e(url('theme.php')) ?>" class="bascule-theme">
                <?= csrf_champ() ?>
                <input type="hidden" name="retour" value="<?= e($_SERVER['REQUEST_URI'] ?? '') ?>">
                <button name="theme" value="sombre" class="vers-sombre" title="Mode clair activé – passer en mode sombre" aria-label="Passer en mode sombre">
                    <?= icone_mode_clair() ?>
                </button>
                <button name="theme" value="clair" class="vers-clair" title="Mode sombre activé – passer en mode clair" aria-label="Passer en mode clair">
                    <?= icone_mode_sombre() ?>
                </button>
            </form>

            <?php if ($u): ?>
                <?php if ($modeGestion): ?>
                    <a class="btn btn-petit btn-contour" href="<?= e(url('index.php')) ?>">Voir le site</a>
                <?php endif; ?>
                <?php // F5 : le membre est accueilli par son pseudo sur toutes les pages (déjà échappé à l'entrée) ?>
                <span class="bonjour">Bonjour, <strong><?= $u['pseudo'] ?></strong>
                    <?php // Badge sur le site public ; dans l'admin, le bandeau « Mode gestion » suffit ?>
                    <?php if ($benevole && !$modeGestion): ?><span class="badge-benevole">Bénévole</span><?php endif; ?>
                </span>
                <form method="post" action="<?= e(url('page/authentification/deconnexion.php')) ?>">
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
