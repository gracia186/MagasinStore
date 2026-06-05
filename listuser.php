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
// TRAITEMENT DU FORMULAIRE D'AJOUT
// Quand on clique sur "Ajouter", le formulaire
// envoie les données en méthode POST
// =============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter'])) {
// Récupération et nettoyage des données du formulaire
$login = trim($_POST['login']);
$password = hash('sha256', trim($_POST['password'])); // chiffrement du mot de passe
$role = trim($_POST['role']);
// Vérification que les champs ne sont pas vides
if (!empty($login) && !empty($_POST['password']) && !empty($role)) {
// Requête préparée pour insérer le nouvel utilisateur (sécurité contre SQL Injection)
$stmt = $pdo->prepare("INSERT INTO Utilisateur (login, password, role) VALUES (:login, :password, :role)");
$stmt->execute([
':login' => $login,
':password' => $password,
':role' => $role
]);
// Après l'ajout, on recharge la page pour afficher le nouveau utilisateur
header('Location: listuser.php');
exit;
} else {
$erreur_ajout = "Veuillez remplir tous les champs.";
}
}
// =============================================
// RÉCUPÉRATION DE TOUS LES UTILISATEURS
// On lit toutes les lignes de la table Utilisateur
// =============================================
$stmt = $pdo->query("SELECT * FROM Utilisateur");
$utilisateurs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Liste des utilisateurs — MagasinStore</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<!-- EN-TÊTE avec logos -->
<header class="header">
<a href="https://uac.bj" target="_blank">
<img src="images/logo_uac.jpg" alt="Logo UAC" class="logo">
</a>
<div class="header-titre">
<h1>Liste des utilisateurs</h1>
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
<!-- Quitter renvoie vers l'accueil -->
<a href="accueil.php" class="btn btn-quitter">Quitter</a>
<!-- Ajouter affiche le formulaire caché -->
<button class="btn btn-ajouter" onclick="toggleFormulaire()">Ajouter</button>
</div>
<!-- MESSAGE D'ERREUR si champs vides -->
<?php if (!empty($erreur_ajout)): ?>
<p class="erreur"><?= htmlspecialchars($erreur_ajout) ?></p>
<?php endif; ?>
<!-- FORMULAIRE D'AJOUT (caché par défaut, visible quand on clique sur Ajouter) -->
<div class="formulaire-ajout" id="formulaire-ajout" style="display:none;">
<h3>Nouvel utilisateur</h3>
<form method="POST">
<label>Login</label>
<input type="text" name="login" required>
<label>Mot de passe</label>
<input type="password" name="password" required>
<label>Rôle</label>
<!-- Liste déroulante pour choisir le rôle -->
<select name="role">
<option value="admin">Admin</option>
<option value="vendeur">Vendeur</option>
</select>
<div class="btn-group">
<button type="submit" name="ajouter" class="btn btn-ajouter">Enregistrer</button>
<!-- Annuler cache le formulaire sans soumettre -->
<button type="button" class="btn btn-quitter" onclick="toggleFormulaire()">Annuler</button>
</div>
</form>
</div>
<!-- TABLEAU DES UTILISATEURS -->
<table class="tableau">
<thead>
<tr>
<th>ID</th>
<th>Login</th>
<th>Rôle</th>
</tr>
</thead>
<tbody>
<?php if (count($utilisateurs) > 0): ?>
<!-- On parcourt chaque utilisateur et on l'affiche dans une ligne -->
<?php foreach ($utilisateurs as $u): ?>
<tr>
<td><?= htmlspecialchars($u['idUser']) ?></td>
<td><?= htmlspecialchars($u['login']) ?></td>
<td><?= htmlspecialchars($u['role']) ?></td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<!-- Si aucun utilisateur trouvé -->
<tr>
<td colspan="3" style="text-align:center;">Aucun utilisateur trouvé.</td>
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
<!-- JAVASCRIPT : affiche ou cache le formulaire d'ajout -->
<script>
function toggleFormulaire() {
const form = document.getElementById('formulaire-ajout');
// Si caché → on affiche, si affiché → on cache
form.style.display = (form.style.display === 'none') ? 'block' : 'none';
}
</script>
</body>
</html>