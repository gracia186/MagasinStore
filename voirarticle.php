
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
// TRAITEMENT DU FORMULAIRE D'AJOUT D'ARTICLE
// =============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter'])) {
// Récupération et nettoyage des données
$design = trim($_POST['design']);
$prix = trim($_POST['prix']);
$categorie = trim($_POST['categorie']);
// Vérification que les champs ne sont pas vides
if (!empty($design) && !empty($prix) && !empty($categorie)) {
// Insertion du nouvel article dans la base de données
$stmt = $pdo->prepare("INSERT INTO Article (design, prix, categorie)
VALUES (:design, :prix, :categorie)");
$stmt->execute([
':design' => $design,
':prix' => $prix,
':categorie' => $categorie
]);
// Rechargement de la page pour afficher le nouvel article
header('Location: voirarticle.php');
exit;
} else {
$erreur_ajout = "Veuillez remplir tous les champs.";
}
}
// =============================================
// RÉCUPÉRATION DE TOUS LES ARTICLES
// =============================================
$stmt = $pdo->query("SELECT * FROM Article");
$articles = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Liste des articles — MagasinStore</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<!-- EN-TÊTE avec logos -->
<header class="header">
<a href="https://uac.bj" target="_blank">
<img src="images/logo_uac.jpg" alt="Logo UAC" class="logo">
</a>
<div class="header-titre">
<h1>Liste des articles</h1>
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
<button class="btn btn-ajouter" onclick="toggleFormulaire()">Ajouter</button>
</div>
<!-- MESSAGE D'ERREUR si champs vides -->
<?php if (!empty($erreur_ajout)): ?>
<p class="erreur"><?= htmlspecialchars($erreur_ajout) ?></p>
<?php endif; ?>
<!-- FORMULAIRE D'AJOUT (caché par défaut) -->
<div class="formulaire-ajout" id="formulaire-ajout" style="display:none;">
<h3>Nouvel article</h3>
<form method="POST">
<label>Désignation</label>
<input type="text" name="design" placeholder="Ex: Chemise blanche" required>
<label>Prix (FCFA)</label>
<!-- type="number" pour n'accepter que des chiffres -->
<input type="number" name="prix" step="0.01" min="0" placeholder="Ex: 5500" required>
<label>Catégorie</label>
<input type="text" name="categorie" placeholder="Ex: Vêtements" required>
<div class="btn-group">
<button type="submit" name="ajouter" class="btn btn-ajouter">Enregistrer</button>
<button type="button" class="btn btn-quitter" onclick="toggleFormulaire()">Annuler</button>
</div>
</form>
</div>
<!-- TABLEAU DES ARTICLES -->
<table class="tableau">
<thead>
<tr>
<th>ID</th>
<th>Désignation</th>
<th>Prix (FCFA)</th>
<th>Catégorie</th>
</tr>
</thead>
<tbody>
<?php if (count($articles) > 0): ?>
<!-- Affichage de chaque article dans une ligne du tableau -->
<?php foreach ($articles as $a): ?>
<tr>
<td><?= htmlspecialchars($a['idArticle']) ?></td>
<td><?= htmlspecialchars($a['design']) ?></td>
<!-- number_format affiche le prix avec 2 décimales -->
<td><?= number_format($a['prix'], 2, ',', ' ') ?> FCFA</td>
<td><?= htmlspecialchars($a['categorie']) ?></td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr>
<td colspan="4" style="text-align:center;">Aucun article enregistré.</td>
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
<!-- JAVASCRIPT : affiche ou cache le formulaire -->
<script>
function toggleFormulaire() {
const form = document.getElementById('formulaire-ajout');
form.style.display = (form.style.display === 'none') ? 'block' : 'none';
}
</script>
</body>
</html>