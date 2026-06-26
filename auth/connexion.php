<?php
global $connexion;
require_once 'db.php';

$titre_page = "Connexion";
include 'includes/header.php';
?>

<div class="formulaire_conteneur">
    <h2>Se connecter</h2>

    <form method="POST" action="auth.php">
        <div class="groupe_formulaire">
            <label for="nom_utilisateur">Nom d'utilisateur:</label>
            <input type="text" id="nom_utilisateur" name="nom_utilisateur" required>
        </div>

        <div class="groupe_formulaire">
            <label for="motdepasse">Mot de passe:</label>
            <input type="password" id="motdepasse" name="motdepasse" required>
        </div>

        <button type="submit" class="bouton_principal">Se connecter</button>
    </form>

    <p>Pas de compte? <a href="inscription.php">S'inscrire</a></p>
</div>

<?php
include 'includes/footer.php';
?>
