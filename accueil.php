<?php
// Démarrage de la session pour vérifier si l'utilisateur est connecté
session_start();
// Si l'utilisateur n'est pas connecté, on le renvoie vers login.php
if (!isset($_SESSION['user'])) {
header('Location: login.php');
exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Accueil — MagasinStore</title>
<!-- Lien vers la feuille de style commune -->
<link rel="stylesheet" href="style.css">
</head>
<body>
<!-- EN-TÊTE : logos + titre -->
<header class="header">
<!-- Logo UAC cliquable -->
<a href="https://uac.bj" target="_blank">
<img src="images/logo_uac.jpg" alt="Logo UAC" class="logo">
</a>
<!-- Titre central -->
<div class="header-titre">
<h1>Bienvenue sur la GAMZ STORE</h1>
<p>Gestion du MagasinStore</p>
</div>
<!-- Logo ENEAM cliquable -->
<a href="https://eneam.uac.bj" target="_blank">
<img src="images/logo_eneam.jpg" alt="Logo ENEAM" class="logo">
</a>
</header>
<!-- MENU DE NAVIGATION : liens vers les différentes pages -->
<nav class="menu">
<ul>
<!-- Chaque lien pointe vers le fichier PHP correspondant -->
<li><a href="listuser.php">Liste des utilisateurs</a></li>
<li><a href="voirarticle.php">Liste des articles</a></li>
<li><a href="voirclient.php">Liste des clients</a></li>
<li><a href="listevente.php">Liste des ventes</a></li>
<li><a href="enregistrementvente.php">Effectuer une vente</a></li>
</ul>
</nav>
<!-- ZONE PRINCIPALE : message de bienvenue -->
<main class="contenu-accueil">
<div class="carte-bienvenue">
<h2>Bonjour, <?= htmlspecialchars($_SESSION['user']) ?> 👋</h2>
<p>Utilisez le menu ci-dessus pour naviguer dans la plateforme.</p>
</div>
</main>
<!-- PIED DE PAGE -->
<footer class="footer">
<p>MagasinStore &copy; 2026 — UAC / ENEAM</p>
<!-- Lien de déconnexion -->
<a href="logout.php" class="btn-logout">Se déconnecter</a>
</footer>
</body>
</html>