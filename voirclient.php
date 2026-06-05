Fichier: voir client.php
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
// TRAITEMENT DU FORMULAIRE D'AJOUT DE CLIENT
// =============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter'])) {
// Récupération et nettoyage des données du formulaire
$nom = trim($_POST['nom']);
$prenom = trim($_POST['prenom']);
$age = trim($_POST['age']);
$adresse = trim($_POST['adresse']);
$ville = trim($_POST['ville']);
$mail = trim($_POST['mail']);
// Vérification que les champs obligatoires ne sont pas vides
if (!empty($nom) && !empty($prenom) && !empty($mail)) {
// Insertion du nouveau client dans la base de données
$stmt = $pdo->prepare("INSERT INTO Client (nom, prenom, age, adresse, ville, mail)
VALUES (:nom, :prenom, :age, :adresse, :ville, :mail)");
$stmt->execute([
':nom' => $nom,
':prenom' => $prenom,
':age' => $age,
':adresse' => $adresse,
':ville' => $ville,
':mail' => $mail
]);
// Rechargement de la page pour afficher le nouveau client
header('Location: voirclient.php');
exit;
} else {
$erreur_ajout = "Veuillez remplir au moins le nom, prénom et mail.";
}
}
// =============================================
// RÉCUPÉRATION DE TOUS LES CLIENTS
// =============================================
$stmt = $pdo->query("SELECT * FROM Client");
$clients = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Liste des clients — MagasinStore</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<!-- EN-TÊTE avec logos -->
<header class="header">
<a href="https://uac.bj" target="_blank">
<img src="images/logo_uac.jpg" alt="Logo UAC" class="logo">
</a>
<div class="header-titre">
<h1>Liste des clients</h1>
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
<!-- MESSAGE D'ERREUR si champs obligatoires vides -->
<?php if (!empty($erreur_ajout)): ?>
<p class="erreur"><?= htmlspecialchars($erreur_ajout) ?></p>
<?php endif; ?>
<!-- FORMULAIRE D'AJOUT (caché par défaut) -->
<div class="formulaire-ajout" id="formulaire-ajout" style="display:none;">
<h3>Nouveau client</h3>
<form method="POST">
<label>Nom <span class="obligatoire">*</span></label>
<input type="text" name="nom" placeholder="Ex: Dossou" required>
<label>Prénom <span class="obligatoire">*</span></label>
<input type="text" name="prenom" placeholder="Ex: Marie" required>
<label>Âge</label>
<!-- min="1" max="120" pour limiter les valeurs acceptées -->
<input type="number" name="age" min="1" max="120" placeholder="Ex: 35">
<label>Adresse</label>
<input type="text" name="adresse" placeholder="Ex: Rue 5 Cadjehoun">
<label>Ville</label>
<input type="text" name="ville" placeholder="Ex: Cotonou">
<label>Email <span class="obligatoire">*</span></label>
<!-- type="email" vérifie automatiquement le format de l'email -->
<input type="email" name="mail" placeholder="Ex: marie@gmail.com" required>
<p class="note">* Champs obligatoires</p>
<div class="btn-group">
<button type="submit" name="ajouter" class="btn btn-ajouter">Enregistrer</button>
<button type="button" class="btn btn-quitter" onclick="toggleFormulaire()">Annuler</button>
</div>
</form>
</div>
<!-- TABLEAU DES CLIENTS -->
<table class="tableau">
<thead>
<tr>
<th>ID</th>
<th>Nom</th>
<th>Prénom</th>
<th>Âge</th>
<th>Adresse</th>
<th>Ville</th>
<th>Email</th>
</tr>
</thead>
<tbody>
<?php if (count($clients) > 0): ?>
<!-- Affichage de chaque client dans une ligne du tableau -->
<?php foreach ($clients as $c): ?>
<tr>
<td><?= htmlspecialchars($c['idClient']) ?></td>
<td><?= htmlspecialchars($c['nom']) ?></td>
<td><?= htmlspecialchars($c['prenom']) ?></td>
<!-- Si l'âge est vide, on affiche un tiret -->
<td><?= !empty($c['age']) ? htmlspecialchars($c['age']) : '—' ?></td>
<td><?= !empty($c['adresse']) ? htmlspecialchars($c['adresse']) : '—' ?></td>
<td><?= !empty($c['ville']) ? htmlspecialchars($c['ville']) : '—' ?></td>
<td><?= htmlspecialchars($c['mail']) ?></td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr>
<td colspan="7" style="text-align:center;">Aucun client enregistré.</td>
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