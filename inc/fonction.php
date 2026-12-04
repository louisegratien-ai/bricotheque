<?php

use JetBrains\PhpStorm\NoReturn;

require __DIR__ . '/../config/database.php';

function requete(string $sql, array $params = []): PDOStatement
{
    $req = db()->prepare($sql);
    $req->execute($params);
    return $req;
}



function e($valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

// Construit une adresse qui part de la racine du site : elle marche quelle que soit
// la profondeur de la page (racine, admin/, page/authentification/...).
function url(string $chemin = ''): string
{
    return BASE_URL . ltrim($chemin, '/');
}

#[NoReturn]
function redirect(string $chemin): void
{
    header('Location: ' . $chemin);
    exit();
}


// Thème choisi par le visiteur (cookie posé par theme.php), clair par défaut
function theme_actuel(): string
{
    return ($_COOKIE['theme'] ?? '') === 'sombre' ? 'sombre' : 'clair';
}

#[NoReturn]
function page_message(int $code, string $titrePage, string $texte, string $lien, string $libelleLien): void
{
    http_response_code($code);
    $titre = $titrePage;
    require __DIR__ . '/header.php';
    echo '<section class="carte message-centre"><h1>' . e($titrePage) . '</h1>'
       . '<p>' . e($texte) . '</p>'
       . '<a class="btn" href="' . e(url($lien)) . '">' . e($libelleLien) . '</a></section>';
    require __DIR__ . '/footer.php';
    exit;
}

function date_fr(?string $date): string
{
    return $date ? date('d/m/Y', strtotime($date)) : '—';
}


function date_longue(string $date): string
{
    $jours = [1 => 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'];
    $mois  = [1 => 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août',
              'septembre', 'octobre', 'novembre', 'décembre'];
    $t = strtotime($date);
    return $jours[(int) date('N', $t)] . ' ' . (int) date('j', $t) . ' ' . $mois[(int) date('n', $t)] . ' ' . date('Y', $t);
}


function est_jour_permanence(string $date): bool
{
    return isset(JOURS_PERMANENCE[(int) date('N', strtotime($date))]);
}


function dates_permanence(int $semaines = SEMAINES_RESERVABLES): array
{
    $dates = [];
    $jour = new DateTime('today');
    $fin  = (new DateTime('today'))->modify('+' . ($semaines * 7 + DUREE_MAX) . ' days');
    while ($jour <= $fin) {
        if (est_jour_permanence($jour->format('Y-m-d'))) {
            $dates[] = $jour->format('Y-m-d');
        }
        $jour->modify('+1 day');
    }
    return $dates;
}


function user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function est_benevole(): bool
{
    return !empty(user()['benevole']);
}


function connecter(array $membre): void
{
    // Nouvel identifiant de session à la connexion (protège de la fixation de session)
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id'       => (int) $membre['id'],
        'pseudo'   => $membre['pseudo'],
        'benevole' => (bool) $membre['est_benevole'],
    ];
}


function exiger_connexion(): void
{
    if (!user()) {
        flash('Connecte-toi pour accéder à cette page.', 'erreur');
        redirect(url('page/authentification/connexion.php'));
    }
}


// Page « introuvable » unique : affichée pour les adresses qui n'existent pas (404.php)
// ET pour l'admin quand on n'est pas bénévole, afin qu'on ne puisse pas deviner que l'admin existe.
#[NoReturn]
function page_introuvable(): void
{
    page_message(404, 'Page introuvable', "La page demandée n'existe pas.", 'index.php', "Retour à l'accueil");
}

function exiger_benevole(): void
{
    if (!est_benevole()) {
        // 404 et non 403 : un 403 dirait « la page existe, mais tu n'as pas le droit »
        page_introuvable();
    }
}


function flash(string $message, string $type = 'succes'): void
{
    $_SESSION['flash'][] = ['message' => $message, 'type' => $type];
}

function afficher_flash(): void
{
    foreach ($_SESSION['flash'] ?? [] as $f) {
        echo '<p class="alerte alerte-' . $f['type'] . '" role="status">' . $f['message'] . '</p>';
    }
    unset($_SESSION['flash']);
}


function csrf_champ(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}


function verifier_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST'
        || !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(400);
        exit('Requête invalide, recharge la page.');
    }
}


function sql_outils(): string
{
    return "SELECT o.*, c.nom AS categorie,
                   CASE WHEN EXISTS (SELECT 1 FROM emprunts em
                                     WHERE em.outils_id = o.id AND em.statut = 'en_cours')
                        THEN 0 ELSE 1 END AS disponible
            FROM outils o
            JOIN categories c ON c.id = o.categories_id
            WHERE o.retirer = 0";
}

function outil_en_cours_emprunt(int $outilId): bool
{
    return (int) requete("SELECT COUNT(*) FROM emprunts WHERE outils_id = ? AND statut = 'en_cours'", [$outilId])->fetchColumn() > 0;
}

function photo_outil(?string $photo): string
{
    return $photo ? url('uploads/' . $photo) : url('uploads/placeholder-outil.png');
}


function enregistrer_photo(array $fichier, ?string &$erreur): ?string
{
    $erreur = null;
    if ($fichier['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (in_array($fichier['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) || $fichier['size'] > UPLOAD_MAX) {
        $erreur = 'La photo dépasse la taille maximale de 2 Mo.';
        return null;
    }
    if ($fichier['error'] !== UPLOAD_ERR_OK) {
        $erreur = "L'envoi de la photo a échoué, réessaie.";
        return null;
    }

    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime  = (new finfo(FILEINFO_MIME_TYPE))->file($fichier['tmp_name']);
    $infos = @getimagesize($fichier['tmp_name']);

    if (!isset($types[$mime]) || $infos === false || $infos['mime'] !== $mime) {
        $erreur = "Le fichier doit être une vraie image au format JPG, PNG ou WebP.";
        return null;
    }

    $nom = bin2hex(random_bytes(8)) . '.' . $types[$mime];
    if (!move_uploaded_file($fichier['tmp_name'], UPLOAD_DIR . $nom)) {
        $erreur = "Impossible d'enregistrer la photo.";
        return null;
    }
    return $nom;
}

function supprimer_photo(?string $photo): void
{
    if ($photo && is_file(UPLOAD_DIR . basename($photo))) {
        unlink(UPLOAD_DIR . basename($photo));
    }
}

function jours_retard(array $emprunt): int
{
    if ($emprunt['statut'] !== 'en_cours') {
        return 0;
    }
    $prevue = new DateTime($emprunt['date_retour_prevue']);
    $auj    = new DateTime('today');
    return $auj > $prevue ? (int) $prevue->diff($auj)->days : 0;
}


function badge_statut(array $emprunt): string
{
    $libelles = ['en_attente' => 'En attente', 'en_cours' => 'En cours', 'rendu' => 'Rendu', 'annule' => 'Annulé'];
    $html = '<span class="statut statut-' . e($emprunt['statut']) . '">' . e($libelles[$emprunt['statut']] ?? $emprunt['statut']) . '</span>';
    $retard = jours_retard($emprunt);
    if ($retard) {
        $html .= ' <span class="badge-retard">⚠ En retard de ' . $retard . ' jour' . ($retard > 1 ? 's' : '') . '</span>';
    }
    return $html;
}


function erreurs_reservation(int $membreId, array $outil, string $debut, string $fin): array
{
    $erreurs = [];
    $auj = date('Y-m-d');
    $dDebut = DateTime::createFromFormat('!Y-m-d', $debut);
    $dFin   = DateTime::createFromFormat('!Y-m-d', $fin);


    if (!$outil['disponible']) {
        $erreurs[] = "Cet outil est actuellement emprunté : il n'est pas réservable pour le moment.";
    }


    $jours = implode(' ou un ', JOURS_PERMANENCE);
    if (!$dDebut || $dDebut->format('Y-m-d') !== $debut) {
        $dDebut = null;
        $erreurs[] = 'Choisis une date de retrait valide.';
    } elseif ($debut < $auj) {
        $erreurs[] = 'La date de retrait ne peut pas être dans le passé.';
    } elseif (!est_jour_permanence($debut)) {
        $erreurs[] = "Le retrait se fait pendant une permanence : choisis un $jours.";
    }
    if (!$dFin || $dFin->format('Y-m-d') !== $fin) {
        $erreurs[] = 'Choisis une date de retour valide.';
    } elseif (!est_jour_permanence($fin)) {
        $erreurs[] = "Le retour se fait pendant une permanence : choisis un $jours.";
    } elseif ($dDebut && $fin <= $debut) {
        $erreurs[] = 'La date de retour doit être après la date de retrait.';
    } elseif ($dDebut && $dDebut->diff($dFin)->days > DUREE_MAX) {
        $limite = (clone $dDebut)->modify('+' . DUREE_MAX . ' days')->format('Y-m-d');
        $erreurs[] = 'Un emprunt dure ' . DUREE_MAX . ' jours au maximum : pour un retrait le '
                   . date_longue($debut) . ', le retour doit se faire au plus tard le ' . date_longue($limite) . '.';
    }


    $retards = requete("SELECT COUNT(*) FROM emprunts
                        WHERE membres_id = ? AND statut = 'en_cours' AND date_retour_prevue < ?", [$membreId, $auj])->fetchColumn();
    if ($retards > 0) {
        $erreurs[] = "Tu as un emprunt en retard : tu pourras de nouveau réserver après l'avoir rapporté au local.";
    }


    $actifs = requete("SELECT COUNT(*) FROM emprunts
                       WHERE membres_id = ? AND statut IN ('en_attente', 'en_cours')", [$membreId])->fetchColumn();
    if ($actifs >= MAX_EMPRUNTS) {
        $erreurs[] = 'Tu as déjà ' . MAX_EMPRUNTS . ' réservations ou emprunts en cours (maximum autorisé).';
    }

    if (!$erreurs) {
        $chevauchement = requete("SELECT COUNT(*) FROM emprunts
                                  WHERE outils_id = ? AND statut IN ('en_attente', 'en_cours')
                                    AND date_debut <= ? AND date_retour_prevue >= ?", [$outil['id'], $fin, $debut])->fetchColumn();
        if ($chevauchement > 0) {
            $erreurs[] = "L'outil est déjà réservé sur une partie de cette période. Choisis d'autres dates.";
        }
    }
    return $erreurs;
}

// Vérifications d'un compte, utilisées par la page profil (O3).
// $membreId : on exclut son propre compte du test de doublon.
// $mdpObligatoire à false : on peut laisser le mot de passe vide pour le garder.
function erreurs_compte(string $pseudo, string $email, string $mdp, string $mdp2, ?int $membreId = null, bool $mdpObligatoire = true): array
{
    $erreurs = [];
    $autre = $membreId ?? 0;

    if ($pseudo === '') {
        $erreurs['pseudo'] = 'Le pseudo est obligatoire.';
    } elseif (!preg_match('/^[\p{L}0-9_-]{3,30}$/u', $pseudo)) {
        $erreurs['pseudo'] = 'Le pseudo doit contenir de 3 à 30 caractères : lettres, chiffres, tiret ou tiret bas.';
    } elseif (requete('SELECT COUNT(*) FROM membres WHERE pseudo = ? AND id <> ?', [$pseudo, $autre])->fetchColumn() > 0) {
        $erreurs['pseudo'] = 'Ce pseudo est déjà utilisé, choisis-en un autre.';
    }

    if ($email === '') {
        $erreurs['email'] = "L'adresse e-mail est obligatoire.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = "L'adresse e-mail n'est pas valide (exemple : nom@domaine.fr).";
    } elseif (requete('SELECT COUNT(*) FROM membres WHERE email = ? AND id <> ?', [$email, $autre])->fetchColumn() > 0) {
        $erreurs['email'] = 'Un compte existe déjà avec cette adresse e-mail.';
    }

    if ($mdpObligatoire || $mdp !== '') {
        $erreurs += erreurs_mot_de_passe($mdp, $mdp2);
    }
    return $erreurs;
}

// RG1 : 8 caractères minimum dont un chiffre, et confirmation identique
function erreurs_mot_de_passe(string $mdp, string $mdp2): array
{
    if (mb_strlen($mdp) < 8) {
        return ['mdp' => 'Le mot de passe doit contenir au moins 8 caractères.'];
    }
    if (!preg_match('/\d/', $mdp)) {
        return ['mdp' => 'Le mot de passe doit contenir au moins un chiffre.'];
    }
    if ($mdp !== $mdp2) {
        return ['mdp2' => 'Les deux mots de passe ne correspondent pas.'];
    }
    return [];
}

function erreur_champ(array $erreurs, string $champ): string
{
    return isset($erreurs[$champ]) ? '<p class="erreur-champ">' . e($erreurs[$champ]) . '</p>' : '';
}


function classe_champ(array $erreurs, string $champ): string
{
    return isset($erreurs[$champ]) ? 'invalide' : '';
}


function nb_messages_a_traiter(): int
{
    return (int) db()->query('SELECT COUNT(*) FROM messages WHERE traite = 0')->fetchColumn();
}


function pagination(int $page, int $nbPages, array $params): string
{
    if ($nbPages <= 1) {
        return '';
    }
    $html = '<nav class="pagination" aria-label="Pages">';
    for ($i = 1; $i <= $nbPages; $i++) {
        $lien = '?' . http_build_query(array_merge($params, ['page' => $i]));
        $html .= $i === $page
            ? '<span class="actif" aria-current="page">' . $i . '</span>'
            : '<a href="' . e($lien) . '">' . $i . '</a>';
    }
    return $html . '</nav>';
}


function etoiles(float $note): string
{
    $pleines = (int) round($note);
    return '<span class="etoiles" aria-label="' . e(number_format($note, 1, ',', '')) . ' sur 5">'
         . str_repeat('★', $pleines) . '<span class="vide">' . str_repeat('★', 5 - $pleines) . '</span></span>';
}
