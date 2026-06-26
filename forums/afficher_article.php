<?php
global $connexion;
require_once 'db.php';

$titre_page = "Article";
include 'includes/header.php';

$id_article = $_GET['id'] ?? null;

if (!$id_article) {
    header('Location: ../index.php');
    exit();
}

$requete = "SELECT f.idForum, f.titre, f.article, f.date, u.nom_utilisateur, u.idUtilisateur
            FROM Forum f
            JOIN Utilisateur u ON f.Utilisateur_idUtilisateur = u.idUtilisateur
            WHERE f.idForum = $id_article";

$resultat = mysqli_query($connexion, $requete);
$article = mysqli_fetch_assoc($resultat);

if (!$article) {
    header('Location: ../index.php');
    exit();
}
?>

<div class="article_carte">
    <h2><?php echo htmlspecialchars($article['titre']); ?></h2>
    <p class="auteur">Par <strong><?php echo htmlspecialchars($article['nom_utilisateur']); ?></strong> - <?php echo $article['date']; ?></p>
    <p><?php echo nl2br(htmlspecialchars($article['article'])); ?></p>
    
    <?php if (isset($_SESSION['idUtilisateur']) && $_SESSION['idUtilisateur'] == $article['idUtilisateur']): ?>
        <div class="boutons_actions">
            <a href="modifier_article.php?id=<?php echo $article['idForum']; ?>" class="btn_modifier">Modifier</a>
            <a href="supprimer_article.php?id=<?php echo $article['idForum']; ?>" class="btn_supprimer" onclick="return confirm('Êtes-vous sûr?');">Supprimer</a>
        </div>
    <?php endif; ?>
</div>

<p><a href="../index.php">Retour à l'accueil</a></p>

<?php
include 'includes/footer.php';
?>
