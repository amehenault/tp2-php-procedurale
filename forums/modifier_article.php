<?php
global $connexion;
require_once 'db.php';
require_once 'includes/check_session.php';

$titre_page = "Modifier un article";
include 'includes/header.php';

$erreur = "";
$succes = "";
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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titre = mysqli_real_escape_string($connexion, $_POST['titre']);
    $contenu_article = mysqli_real_escape_string($connexion, $_POST['article']);

    if (empty($titre) || empty($contenu_article)) {
        $erreur = "Le titre et l'article sont obligatoires.";
    } else {
        $modifier = "UPDATE Forum SET titre = '$titre', article = '$contenu_article' WHERE idForum = $id_article";

        if (mysqli_query($connexion, $modifier)) {
            $succes = "Article modifié avec succès!";
            header('Refresh: 2; url=../index.php');
        } else {
            $erreur = "Erreur: " . mysqli_error($connexion);
        }
    }
}
?>

<div class="formulaire_conteneur">
    <h2>Modifier l'article</h2>

    <?php if ($erreur): ?>
        <div class="message_erreur"><?php echo $erreur; ?></div>
    <?php endif; ?>

    <?php if ($succes): ?>
        <div class="message_succes"><?php echo $succes; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="groupe_formulaire">
            <label for="titre">Titre:</label>
            <input type="text" id="titre" name="titre" value="<?php echo htmlspecialchars($article['titre']); ?>" required>
        </div>

        <div class="groupe_formulaire">
            <label for="article">Contenu:</label>
            <textarea id="article" name="article" required><?php echo htmlspecialchars($article['article']); ?></textarea>
        </div>

        <button type="submit" class="bouton_principal">Mettre à jour</button>
    </form>

    <p><a href="../index.php">Retour à l'accueil</a></p>
</div>

<?php
include 'includes/footer.php';
?>
