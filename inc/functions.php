<?php

function nettoyage(string $string):string {
    return trim(htmlspecialchars($string));
}

function mdpHash(string $mdp):string
{
    return password_hash($mdp, PASSWORD_DEFAULT);
}

function executeSql($pdo ,string $sql, array $data)
{
    $requete = $pdo->prepare($sql);
    $requete->execute($data);
    return $requete;
}