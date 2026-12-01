<?php
session_start();
$pseudo = $_SESSION['pseudo'];
echo "hello $pseudo";