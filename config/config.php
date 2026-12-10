<?php
// Configuration générale : base de données, adresse du site, informations de l'association
// et règles de prêt. Chargé par toutes les pages (via inc/fonction.php puis config/database.php).
// Connexion à la base MySQL (XAMPP : utilisateur root sans mot de passe)
define('DB_HOST', 'localhost');
define('DB_NAME', 'bricotheque');
define('DB_USER', 'root');
define('DB_PASS', '');

// Adresse de la racine du site vue par le navigateur (http://localhost/bricotheque/).
// À changer pour la mise en ligne, par exemple '/' si le site est à la racine du domaine.
define('BASE_URL', '/bricotheque/');

// Informations de l'association, affichées sur l'accueil, la page association et le pied de page (F1)
define('ASSO_ADRESSE', '12 rue Saint-Romain, 76000 Rouen');
define('ASSO_TEL', '02 35 00 00 00');
define('ASSO_TEL_NOTE', 'répondeur en dehors des permanences');
define('ASSO_EMAIL', 'contact@labricotheque.fr');
define('ASSO_INSTAGRAM', 'labricotheque.rouen');
define('ASSO_HORAIRES', "Mercredi\u{00A0}17\u{00A0}h\u{00A0}–\u{00A0}19\u{00A0}h · Samedi\u{00A0}10\u{00A0}h\u{00A0}–\u{00A0}12\u{00A0}h");
define('ASSO_COTISATION', '15 € par an');
define('ASSO_COTISATION_INFO', "La cotisation de 15 € par an se paie au local pendant une permanence, en espèces ou par chèque. Elle vaut pour l'année civile et doit être réglée avant de pouvoir réserver.");
// Règles de prêt : jours de permanence (retraits et retours), semaines réservables à l'avance,
// durée maximale d'un emprunt (RG4), réservations/emprunts en cours au maximum (RG5), outils par page (O2)
define('JOURS_PERMANENCE', [3 => 'mercredi', 6 => 'samedi']);
define('SEMAINES_RESERVABLES', 8);
define('DUREE_MAX', 14);
define('MAX_EMPRUNTS', 3);
define('OUTILS_PAR_PAGE', 8);
// Photos des outils : dossier d'enregistrement et taille maximale de 2 Mo (RG10)
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_MAX', 2 * 1024 * 1024);
// États possibles d'un outil (liste fermée, vérifiée à l'enregistrement)
define('ETAT_AUTORISE', ['neuf', 'bon', 'usé']);
// Fuseau horaire de Paris : indispensable pour calculer les retards au bon jour
date_default_timezone_set('Europe/Paris');
define('COTISATION', 15);
define('MOYEN_PAIEMENT', ['cheque' => 'Chèque', 'especes' => 'Espèces']);

// Session démarrée une seule fois pour toutes les pages (connexion, messages flash, jeton CSRF)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
