<?php
session_start();
require 'connexion.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'];
    $password = hash('sha256',$_POST['password']); // non, on hash
    $stmt = $pdo->prepare("SELECT * FROM Utilisateur WHERE login = :login AND password = :password");
    $stmt->execute([':login' => $login, ':password' => hash('sha256', $_POST['password'])]);
    $user = $stmt->fetch();

if ($user) {
    $_SESSION['user'] = $user['login'];
    header('Location: accueil.php');
    exit;
} else {
    $erreur = "Login ou mot de passe incorrect.";
}
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion — MagasinStore</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <h2>Connexion</h2>
        <?php if ($erreur): ?>
            <p class="erreur"><?= $erreur ?></p>
        <?php endif; ?>
        <form method="POST">
            <label>Login</label>
            <input type="text" name="login" required>
            <label>Mot de passe</label>
            <input type="password" name="password" required>
            <div class="btn-group">
                <button type="submit" name="connecter">Se connecter</button>
                <button type="button" onclick="window.location='inscription.php'">S'inscrire</button>
            </div>
        </form>
    </div>
</body>
</html>