Fichier: detail commande.php
<?php
// Démarrage de la session
session_start();
// Vérification de la connexion
if (!isset($_SESSION['user'])) {
header('Location: login.php');
exit;
}
require 'connexion.php';
// =============================================
// RÉCUPÉRATION DE L'ID DE LA COMMANDE
// L'id arrive dans l'URL : ?id=1
// On vérifie qu'il est bien présent et numérique
// =============================================
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
header('Location: listevente.php');
exit;
}
$idCom = intval($_GET['id']);
// =============================================
// RÉCUPÉRATION DES INFOS GÉNÉRALES
// DE LA COMMANDE + NOM DU CLIENT
// =============================================
$stmtCom = $pdo->prepare("
SELECT
c.idCom,
c.date,
c.montant,
cl.nom,
cl.prenom,
cl.mail,
cl.ville
FROM Commande c
JOIN Client cl ON c.idClient = cl.idClient
WHERE c.idCom = :idCom
");
$stmtCom->execute([':idCom' => $idCom]);
$commande = $stmtCom->fetch();
// Si la commande n'existe pas, on retourne à la liste
if (!$commande) {
header('Location: listevente.php');
exit;
}
// =============================================
// RÉCUPÉRATION DES ARTICLES DE LA COMMANDE
// Via la table Contenir (table de liaison)
// =============================================
$stmtArticles = $pdo->prepare("
SELECT
a.design,
a.categorie,
a.prix,
co.qte_com,
-- Calcul du sous-total par article
(a.prix * co.qte_com) AS sous_total
FROM Contenir co
JOIN Article a ON co.idArticle = a.idArticle
WHERE co.idCom = :idCom
");
$stmtArticles->execute([':idCom' => $idCom]);
$articles = $stmtArticles->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Détail commande #<?= $idCom ?> — MagasinStore</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<!-- EN-TÊTE avec logos -->
<header class="header">
<a href="https://uac.bj" target="_blank">
<img src="images/logo_uac.jpg" alt="Logo UAC" class="logo">
</a>
<div class="header-titre">
<h1>Détail de la commande #<?= $idCom ?></h1>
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
<div class="barre-actions">
<!-- Retour à la liste des ventes -->
<a href="listevente.php" class="btn btn-quitter">Retour</a>
</div>
<!-- FICHE INFORMATIONS CLIENT ET COMMANDE -->
<div class="fiche-detail">
<div class="fiche-section">
<h3>Informations client</h3>
<p><strong>Nom :</strong>
<?= htmlspecialchars($commande['prenom'] . ' ' . $commande['nom']) ?>
</p>
<p><strong>Email :</strong>
<?= htmlspecialchars($commande['mail']) ?>
</p>
<p><strong>Ville :</strong>
<?= !empty($commande['ville']) ? htmlspecialchars($commande['ville']) : '—' ?>
</p>
</div>
<div class="fiche-section">
<h3>Informations commande</h3>
<p><strong>N° Commande :</strong> #<?= $idCom ?></p>
<p><strong>Date :</strong>
<?= date('d/m/Y', strtotime($commande['date'])) ?>
</p>
<p><strong>Montant total :</strong>
<?= number_format($commande['montant'], 2, ',', ' ') ?> FCFA
</p>
</div>
</div>
<!-- TABLEAU DES ARTICLES DE LA COMMANDE -->
<h3 class="titre-tableau">Articles commandés</h3>
<table class="tableau">
<thead>
<tr>
<th>Désignation</th>
<th>Catégorie</th>
<th>Prix unitaire</th>
<th>Quantité</th>
<th>Sous-total</th>
</tr>
</thead>
<tbody>
<?php if (count($articles) > 0): ?>
<?php foreach ($articles as $a): ?>
<tr>
<td><?= htmlspecialchars($a['design']) ?></td>
<td><?= htmlspecialchars($a['categorie']) ?></td>
<td><?= number_format($a['prix'], 2, ',', ' ') ?> FCFA</td>
<td><?= htmlspecialchars($a['qte_com']) ?></td>
<td><?= number_format($a['sous_total'], 2, ',', ' ') ?> FCFA</td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr>
<td colspan="5" style="text-align:center;">
Aucun article trouvé.
</td>
</tr>
<?php endif; ?>
</tbody>
<!-- LIGNE TOTAL EN BAS DU TABLEAU -->
<tfoot>
<tr class="ligne-total">
<td colspan="4"><strong>TOTAL</strong></td>
<td>
<strong>
<?= number_format($commande['montant'], 2, ',', ' ') ?> FCFA
</strong>
</td>
</tr>
</tfoot>
</table>
</main>
<!-- PIED DE PAGE -->
<footer class="footer">
<p>MagasinStore &copy; 2026 — UAC / ENEAM</p>
<a href="logout.php" class="btn-logout">Se déconnecter</a>
</footer>
</body>
</html>

