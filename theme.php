<?php
require __DIR__ . '/inc/fonction.php';
verifier_post();

$theme = ($_POST['theme'] ?? '') === 'sombre' ? 'sombre' : 'clair';
setcookie('theme', $theme, [
    'expires'  => time() + 365 * 24 * 3600,
    'path'     => '/',
    'samesite' => 'Lax',
    'httponly' => true,
]);

// Retour sur la page d'où vient le visiteur, seulement si c'est une adresse de ce site
$retour = $_POST['retour'] ?? '';
if (!preg_match('#^/(?!/)[^\s\\\\]*$#', $retour)) {
    $retour = url('index.php');
}
redirect($retour);
