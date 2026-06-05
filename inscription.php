Fichier: inscription.php
<?php
session_start();
require 'connexion.php';
$erreur = '';
$succes = '';
// =============================================
// TRAITEMENT DU FORMULAIRE D'INSCRIPTION
// =============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['inscrire'])) {
$login = trim($_POST['login']);
$password = trim($_POST['password']);
$confirm = trim($_POST['confirm']);
$role = 'vendeur'; // Par défaut, tout nouvel inscrit est vendeur
// Seul un admin peut avoir le rôle admin
// Vérification que les champs ne sont pas vides
if (empty($login) || empty($password) || empty($confirm)) {
$erreur = "Veuillez remplir tous les champs.";
// Vérification que les deux mots de passe correspondent
} elseif ($password !== $confirm) {
$erreur = "Les mots de passe ne correspondent pas.";
// Vérification que le mot de passe fait au moins 6 caractères
} elseif (strlen($password) < 6) {
$erreur = "Le mot de passe doit contenir au moins 6 caractères.";
} else {
// Vérification que le login n'existe pas déjà dans la BDD
$stmtCheck = $pdo->prepare("SELECT idUser FROM Utilisateur WHERE login = :login");
$stmtCheck->execute([':login' => $login]);
if ($stmtCheck->fetch()) {
// Ce login est déjà pris
$erreur = "Ce login est déjà utilisé. Choisissez-en un autre.";
} else {
// Chiffrement du mot de passe avant enregistrement
$passwordHash = hash('sha256', $password);
// Insertion du nouvel utilisateur dans la BDD
$stmt = $pdo->prepare("INSERT INTO Utilisateur (login, password, role)
VALUES (:login, :password, :role)");
$stmt->execute([
':login' => $login,
':password' => $passwordHash,
':role' => $role
]);
// Message de succès — on ne connecte pas automatiquement
$succes = "Compte créé avec succès ! Vous pouvez maintenant vous connecter.";
}
}
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Inscription — MagasinStore</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="login-container">
<h2>Créer un compte</h2>
<!-- MESSAGE DE SUCCÈS -->
<?php if (!empty($succes)): ?>
<p class="succes"><?= htmlspecialchars($succes) ?></p>
<div style="text-align:center; margin-top:10px;">
<a href="login.php" class="btn btn-ajouter">Se connecter</a>
</div>
<?php else: ?>
<!-- MESSAGE D'ERREUR -->
<?php if (!empty($erreur)): ?>
<p class="erreur"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>
<!-- FORMULAIRE D'INSCRIPTION -->
<form method="POST">
<label>Login</label>
<input type="text" name="login"
placeholder="Choisissez un login" required>
<label>Mot de passe</label>
<input type="password" name="password"
placeholder="Au moins 6 caractères" required>
<label>Confirmer le mot de passe</label>
<!-- Champ de confirmation pour éviter les fautes de frappe -->
<input type="password" name="confirm"
placeholder="Répétez le mot de passe" required>
<div class="btn-group">
<button type="submit" name="inscrire" class="btn btn-ajouter">
S'inscrire
</button>
<!-- Retour vers la page de connexion -->
<a href="login.php" class="btn btn-quitter">Retour</a>
</div>
</form>
<?php endif; ?>
</div>
</body>
</html>

