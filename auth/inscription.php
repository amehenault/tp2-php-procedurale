<?php
global $connexion;
require_once 'db.php';

$titre_page = "S'inscrire";
include 'includes/header.php';

$erreur = "";
$succes = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = mysqli_real_escape_string($connexion, $_POST['nom']);
    $nom_utilisateur = mysqli_real_escape_string($connexion, $_POST['nom_utilisateur']);
    $motdepasse = $_POST['motdepasse'];
    $motdepasse_confirmation = $_POST['motdepasse_confirmation'];
    $date_naissance = $_POST['date_naissance'];

    if (empty($nom) || empty($nom_utilisateur) || empty($motdepasse) || empty($date_naissance)) {
        $erreur = "Tous les champs sont obligatoires.";
    } elseif ($motdepasse !== $motdepasse_confirmation) {
        $erreur = "Les mots de passe ne correspondent pas.";
    } elseif (strlen($motdepasse) < 6) {
        $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
    } else {
        $verifier = "SELECT * FROM Utilisateur WHERE nom_utilisateur = '$nom_utilisateur'";
        $resultat = mysqli_query($connexion, $verifier);

        if (mysqli_num_rows($resultat) > 0) {
            $erreur = "Ce nom d'utilisateur existe déjà.";
        } else {
            $motdepasse_hash = password_hash($motdepasse, PASSWORD_DEFAULT);

            $inserer = "INSERT INTO Utilisateur (nom, nom_utilisateur, mot_de_passe, date_de_naissance)
                        VALUES ('$nom', '$nom_utilisateur', '$motdepasse_hash', '$date_naissance')";

            if (mysqli_query($connexion, $inserer)) {
                $succes = "Inscription réussie! Vous pouvez maintenant <a href='connexion.php'>vous connecter</a>.";
            } else {
                $erreur = "Erreur lors de l'inscription: " . mysqli_error($connexion);
            }
        }
    }
}
?>

<div class="formulaire_conteneur">
    <h2>Créer un compte</h2>

    <?php if ($erreur): ?>
        <div class="message_erreur"><?php echo $erreur; ?></div>
    <?php endif; ?>

    <?php if ($succes): ?>
        <div class="message_succes"><?php echo $succes; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="groupe_formulaire">
            <label for="nom">Nom complet:</label>
            <input type="text" id="nom" name="nom" required>
        </div>

        <div class="groupe_formulaire">
            <label for="nom_utilisateur">Nom d'utilisateur:</label>
            <input type="text" id="nom_utilisateur" name="nom_utilisateur" required>
        </div>

        <div class="groupe_formulaire">
            <label for="motdepasse">Mot de passe:</label>
            <input type="password" id="motdepasse" name="motdepasse" required>
        </div>

        <div class="groupe_formulaire">
            <label for="motdepasse_confirmation">Confirmer le mot de passe:</label>
            <input type="password" id="motdepasse_confirmation" name="motdepasse_confirmation" required>
        </div>

        <div class="groupe_formulaire">
            <label for="date_naissance">Date de naissance:</label>
            <input type="date" id="date_naissance" name="date_naissance" required>
        </div>

        <button type="submit" class="bouton_principal">S'inscrire</button>
    </form>

    <p>Vous avez déjà un compte? <a href="connexion.php">Se connecter</a></p>
</div>

<?php
include 'includes/footer.php';
?>
