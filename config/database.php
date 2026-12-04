<?php
// Connexion à la base de données avec PDO.
require __DIR__ . "/config.php";

// Renvoie la connexion : créée au premier appel, puis réutilisée grâce à « static ».
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        // BRICO_DSN permet d'utiliser une autre base (tests) sans toucher au code
        $dsn = getenv('BRICO_DSN') ?: 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        // Erreurs SQL levées en exceptions, résultats en tableaux associatifs, vraies requêtes préparées
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}