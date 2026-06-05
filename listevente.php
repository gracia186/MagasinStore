Fichier: liste vente.php
<?php
// Démarrage de la session
session_start();
// Vérification : si l'utilisateur n'est pas connecté, on le renvoie à login.php
if (!isset($_SESSION['user'])) {
header('Location: login.php');
exit;
}
// Connexion à la base de données
require 'connexion.php';
// =============================================
// RÉCUPÉRATION DE TOUTES LES VENTES
// On fait une jointure pour afficher le nom du
// client au lieu de juste son idClient
// =============================================
$stmt = $pdo->query("
SELECT
c.idCom,
c.date,
cl.nom,
cl.prenom,
c.montant
FROM Commande c
-- Jointure avec Client pour récupérer nom et prénom
JOIN Client cl ON c.idClient = cl.idClient
ORDER BY c.date DESC
");
$ventes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Liste des ventes — MagasinStore</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<!-- EN-TÊTE avec logos -->
<header class="header">
<a href="https://uac.bj" target="_blank">
<img src="images/logo_uac.jpg" alt="Logo UAC" class="logo">
</a>
<div class="header-titre">
<h1>Liste des ventes</h1>
</div>
<a href="https://eneam.uac.bj" target="_blank">
<img src="images/logo_eneam.jpg" alt="Logo ENEAM" class="logo">
</a>
</header>
<!-- MENU DE NAVIGATION -->
<nav class="menu">
<ul>
<li><a href="accueil.php">Accueil</a></li>
<li><a href="listuser.php">Liste des utilisateurs</a></li>
<li><a href="voirarticle.php">Liste des articles</a></li>
<li><a href="voirclient.php">Liste des clients</a></li>
<li><a href="listevente.php">Liste des ventes</a></li>
<li><a href="enregistrementvente.php">Effectuer une vente</a></li>
</ul>
</nav>
<!-- CONTENU PRINCIPAL -->
<main class="contenu">
<!-- BOUTONS QUITTER ET AJOUTER -->
<div class="barre-actions">
<a href="accueil.php" class="btn btn-quitter">Quitter</a>
<!-- Ajouter redirige vers le formulaire d'enregistrement de vente -->
<a href="enregistrementvente.php" class="btn btn-ajouter">Ajouter</a>
</div>
<!-- TABLEAU DES VENTES -->
<table class="tableau">
<thead>
<tr>
<th>N° Commande</th>
<th>Date</th>
<th>Client</th>
<th>Montant (FCFA)</th>
<th>Détails</th>
</tr>
</thead>
<tbody>
<?php if (count($ventes) > 0): ?>
<?php foreach ($ventes as $v): ?>
<tr>
<td><?= htmlspecialchars($v['idCom']) ?></td>
<!-- date() formate la date en format français -->
<td><?= date('d/m/Y', strtotime($v['date'])) ?></td>
<td><?= htmlspecialchars($v['prenom'] . ' ' . $v['nom']) ?></td>
<td><?= number_format($v['montant'], 2, ',', ' ') ?> FCFA</td>
<!-- Lien vers le détail de la commande -->
<td>
<a href="detailcommande.php?id=<?= $v['idCom'] ?>" class="btn btn-detail">
Voir détail
</a>
</td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr>
<td colspan="5" style="text-align:center;">Aucune vente enregistrée.</td>
</tr>
<?php endif; ?>
</tbody>
</table>
</main>
<!-- PIED DE PAGE -->
<footer class="footer">
<p>MagasinStore &copy; 2026 — UAC / ENEAM</p>
<a href="logout.php" class="btn-logout">Se déconnecter</a>
</footer>
</body>
</html>


