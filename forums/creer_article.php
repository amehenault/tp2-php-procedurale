<?php
global $connexion;
require_once 'db.php';
require_once 'includes/check_session.php';

$titre_page = "Créer un article";
include 'includes/header.php';

$erreur = "";
$succes = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titre = mysqli_real_escape_string($connexion, $_POST['titre']);
    $article = mysqli_real_escape_string($connexion, $_POST['article']);

    if (empty($titre) || empty($article)) {
        $erreur = "Le titre et l'article sont obligatoires.";
    } else {
        $id_utilisateur = $_SESSION['idUtilisateur'];
        $inserer = "INSERT INTO Forum (titre, article, Utilisateur_idUtilisateur, date)
                    VALUES ('$titre', '$article', $id_utilisateur, NOW())";

        if (mysqli_query($connexion, $inserer)) {
            $succes = "Article créé avec succès!";
            header('Refresh: 2; url=../index.php');
        } else {
            $erreur = "Erreur: " . mysqli_error($connexion);
        }
    }
}
?>

<div class="formulaire_conteneur">
    <h2>Créer un nouvel article</h2>

    <?php if ($erreur): ?>
        <div class="message_erreur"><?php echo $erreur; ?></div>
    <?php endif; ?>

    <?php if ($succes): ?>
        <div class="message_succes"><?php echo $succes; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="groupe_formulaire">
            <label for="titre">Titre:</label>
            <input type="text" id="titre" name="titre" required>
        </div>

        <div class="groupe_formulaire">
            <label for="article">Contenu:</label>
            <textarea id="article" name="article" required></textarea>
        </div>

        <button type="submit" class="bouton_principal">Publier</button>
    </form>

    <p><a href="../index.php">Retour à l'accueil</a></p>
</div>

<?php
include 'includes/footer.php';
?>
