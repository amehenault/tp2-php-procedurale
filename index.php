<?php
global $connexion;
require_once 'db.php';

$titre_page = "Accueil";
include 'includes/header.php';
?>

<h2>Articles du Forum</h2>

<?php
$requete = "SELECT f.idForum, f.titre, f.article, f.date, u.nom_utilisateur, u.idUtilisateur
            FROM Forum f
            JOIN Utilisateur u ON f.Utilisateur_idUtilisateur = u.idUtilisateur
            ORDER BY f.date DESC";

$resultat = mysqli_query($connexion, $requete);

if (mysqli_num_rows($resultat) > 0) {
    while ($ligne = mysqli_fetch_assoc($resultat)) {
        ?>
        <div class="article_carte">
            <h3><?php echo htmlspecialchars($ligne['titre']); ?></h3>
            <p class="auteur">Par <strong><?php echo htmlspecialchars($ligne['nom_utilisateur']); ?></strong> - <?php echo $ligne['date']; ?></p>
            <p><?php echo nl2br(htmlspecialchars($ligne['article'])); ?></p>
            
            <?php if (isset($_SESSION['idUtilisateur']) && $_SESSION['idUtilisateur'] == $ligne['idUtilisateur']): ?>
                <div class="boutons_actions">
                    <a href="forums/modifier_article.php?id=<?php echo $ligne['idForum']; ?>" class="btn_modifier">Modifier</a>
                    <a href="forums/supprimer_article.php?id=<?php echo $ligne['idForum']; ?>" class="btn_supprimer" onclick="return confirm('Êtes-vous sûr?');">Supprimer</a>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }
} else {
    echo "<p>Aucun article pour le moment.</p>";
}
?>

<?php
include 'includes/footer.php';
?>
