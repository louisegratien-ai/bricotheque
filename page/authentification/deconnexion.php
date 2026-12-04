<?php
// Déconnexion (F5) : uniquement par le formulaire POST du menu, jamais par un simple lien.
require __DIR__ . '/../../inc/fonction.php';
verifier_post();

// On retire le membre de la session, puis on change l'identifiant de session
unset($_SESSION['user']);
session_regenerate_id(true);
flash('Déconnexion réussie. À bientôt !');
redirect(url('index.php'));
