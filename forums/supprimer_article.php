<?php
global $connexion;
require_once 'db.php';
require_once 'includes/check_session.php';

$id_article = $_GET['id'] ?? null;

if (!$id_article) {
    header('Location: ../index.php');
    exit();
}

$requete = "SELECT * FROM Forum WHERE idForum = $id_article";
$resultat = mysqli_query($connexion, $requete);
$article = mysqli_fetch_assoc($resultat);

if ($article['Utilisateur_idUtilisateur'] != $_SESSION['idUtilisateur']) {
    header('Location: ../index.php');
    exit();
}

$supprimer = "DELETE FROM Forum WHERE idForum = $id_article";
mysqli_query($connexion, $supprimer);

header('Location: ../index.php');
exit();
?>
