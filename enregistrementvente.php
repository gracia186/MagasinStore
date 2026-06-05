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
// TRAITEMENT DU FORMULAIRE DE VENTE
// =============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enregistrer'])) {
$idClient = trim($_POST['idClient']);
$idArticle = trim($_POST['idArticle']);
$qte = trim($_POST['qte']);
$date = date('Y-m-d'); // date du jour automatique
if (!empty($idClient) && !empty($idArticle) && !empty($qte)) {
// Récupération du prix de l'article pour calculer le montant
$stmtPrix = $pdo->prepare("SELECT prix FROM Article WHERE idArticle = :idArticle");
$stmtPrix->execute([':idArticle' => $idArticle]);
$article = $stmtPrix->fetch();
if ($article) {
// Calcul du montant total = prix × quantité
$montant = $article['prix'] * $qte;
// Insertion dans la table Commande
$stmtCom = $pdo->prepare("INSERT INTO Commande (date, idClient, montant)
VALUES (:date, :idClient, :montant)");
$stmtCom->execute([
':date' => $date,
':idClient' => $idClient,
':montant' => $montant
]);
// Récupération de l'id de la commande qui vient d'être créée
$idCom = $pdo->lastInsertId();
// Insertion dans la table Contenir (lien commande-article)
$stmtCont = $pdo->prepare("INSERT INTO Contenir (idCom, idArticle, qte_com)
VALUES (:idCom, :idArticle, :qte)");
$stmtCont->execute([
':idCom' => $idCom,
':idArticle'=> $idArticle,
':qte' => $qte
]);
// Redirection vers la liste des ventes
header('Location: listevente.php');
exit;
}
} else {
$erreur = "Veuillez remplir tous les champs.";
}
}
// Récupération des clients pour la liste déroulante
$clients = $pdo->query("SELECT idClient, nom, prenom FROM Client")->fetchAll();
// Récupération des articles pour la liste déroulante
$articles = $pdo->query("SELECT idArticle, design, prix FROM Article")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Enregistrement vente — MagasinStore</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<!-- EN-TÊTE avec logos -->
<header class="header">
<a href="https://uac.bj" target="_blank">
<img src="images/logo_uac.jpg" alt="Logo UAC" class="logo">
</a>
<div class="header-titre">
<h1>Enregistrement d'une vente</h1>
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
<a href="accueil.php" class="btn btn-quitter">Quitter</a>
</div>
<!-- MESSAGE D'ERREUR -->
<?php if (!empty($erreur)): ?>
<p class="erreur"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>
<!-- FORMULAIRE D'ENREGISTREMENT DE VENTE -->
<div class="formulaire-ajout" style="display:block; max-width:500px;">
<h3>Nouvelle vente</h3>
<form method="POST">
<label>Client</label>
<!-- Liste déroulante des clients existants -->
<select name="idClient" required>
<option value="">-- Choisir un client --</option>
<?php foreach ($clients as $c): ?>
<option value="<?= $c['idClient'] ?>">
<?= htmlspecialchars($c['prenom'] . ' ' . $c['nom']) ?>
</option>
<?php endforeach; ?>
</select>
<label>Article</label>
<!-- Liste déroulante des articles avec prix -->
<select name="idArticle" required onchange="calculerTotal()">
<option value="">-- Choisir un article --</option>
<?php foreach ($articles as $a): ?>
<!-- data-prix stocke le prix pour le calcul automatique -->
<option value="<?= $a['idArticle'] ?>"
data-prix="<?= $a['prix'] ?>">
<?= htmlspecialchars($a['design']) ?>
(<?= number_format($a['prix'], 2, ',', ' ') ?> FCFA)
</option>
<?php endforeach; ?>
</select>
<label>Quantité</label>
<input type="number" name="qte" id="qte" min="1"
placeholder="Ex: 2" required onchange="calculerTotal()">
<label>Prix unitaire (FCFA)</label>
<!-- Champ en lecture seule, rempli automatiquement -->
<input type="text" id="prix" readonly placeholder="Sélectionner un article">
<label>Total (FCFA)</label>
<!-- Champ en lecture seule, calculé automatiquement -->
<input type="text" id="total" readonly placeholder="Calculé automatiquement">
<div class="btn-group">
<button type="submit" name="enregistrer" class="btn btn-ajouter">
Enregistrer
</button>
<a href="listevente.php" class="btn btn-quitter">Annuler</a>
</div>
</form>
</div>
</main>
<!-- PIED DE PAGE -->
<footer class="footer">
<p>MagasinStore &copy; 2026 — UAC / ENEAM</p>
<a href="logout.php" class="btn-logout">Se déconnecter</a>
</footer>
<!-- JAVASCRIPT : calcul automatique du total -->
<script>
function calculerTotal() {
// Récupération de l'article sélectionné
const select = document.querySelector('select[name="idArticle"]');
const option = select.options[select.selectedIndex];
// Récupération du prix stocké dans data-prix
const prix = parseFloat(option.getAttribute('data-prix')) || 0;
// Récupération de la quantité
const qte = parseInt(document.getElementById('qte').value) || 0;
// Affichage du prix unitaire
document.getElementById('prix').value = prix > 0 ? prix.toFixed(2) + ' FCFA' : '';
// Calcul et affichage du total
document.getElementById('total').value = prix > 0 && qte > 0
? (prix * qte).toFixed(2) + ' FCFA' : '';
}
</script>
</body>
</html>

