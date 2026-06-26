<?php
global $connexion;
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: connexion.php');
    exit();
}

$nom_utilisateur = mysqli_real_escape_string($connexion, $_POST['nom_utilisateur']);
$motdepasse = $_POST['motdepasse'];

$requete = "SELECT * FROM Utilisateur WHERE nom_utilisateur = '$nom_utilisateur'";
$resultat = mysqli_query($connexion, $requete);

if (mysqli_num_rows($resultat) == 1) {
    $utilisateur = mysqli_fetch_assoc($resultat);

    if (password_verify($motdepasse, $utilisateur['mot_de_passe'])) {
        $_SESSION['idUtilisateur'] = $utilisateur['idUtilisateur'];
        $_SESSION['nom_utilisateur'] = $utilisateur['nom_utilisateur'];
        $_SESSION['nom'] = $utilisateur['nom'];

        header('Location: ../index.php');
        exit();
    } else {
        header('Location: connexion.php?erreur=motdepasse');
        exit();
    }
} else {
    header('Location: connexion.php?erreur=utilisateur');
    exit();
}
?>
