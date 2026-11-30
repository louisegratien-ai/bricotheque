<?php
session_start();
$pseudo = $_SESSION['membres']['pseudo'];
echo "hello $pseudo";