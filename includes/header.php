<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($titre_page) ? htmlspecialchars($titre_page) : "Forum Collège"; ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav class="menu_navigation">
    <div class="menu_contenu">
        <h1>Forum Collège</h1>
        <ul>
            <li><a href="../index.php">Accueil</a></li>
            <?php if (isset($_SESSION['idUtilisateur'])): ?>
                <li><a href="../forums/creer_article.php">Créer un article</a></li>
                <li><a href="../auth/deconnexion.php">Déconnexion (<?php echo $_SESSION['nom_utilisateur']; ?>)</a></li>
            <?php else: ?>
                <li><a href="../auth/connexion.php">Connexion</a></li>
                <li><a href="../auth/inscription.php">S'inscrire</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<div class="conteneur">
