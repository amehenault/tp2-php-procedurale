<?php
session_start();

$serveur = "localhost";
$utilisateur = "root";
$motdepasse = "admin";
$base_donnees = "forum_collegue";

$connexion = mysqli_connect($serveur, $utilisateur, $motdepasse, $base_donnees);

if (!$connexion) {
    die("Erreur de connexion: " . mysqli_connect_error());
}

global $connexion;
?>
