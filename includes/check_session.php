<?php
if (!isset($_SESSION['idUtilisateur'])) {
    header('Location: ../auth/connexion.php');
    exit();
}
?>
