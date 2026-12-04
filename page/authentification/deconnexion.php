<?php
require __DIR__ . '/../../inc/fonction.php';
verifier_post();

unset($_SESSION['user']);
session_regenerate_id(true);
flash('Tu es déconnecté. À bientôt !');
redirect(url('index.php'));
