<?php
session_start();

// 🔐 Vérification connexion
if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit();
}

// Variables utilisateur
$userName = $_SESSION['name'];
$userRole = $_SESSION['role'];

// Connexion DB (optionnel ici si tu n'en as pas besoin)
$conn = new mysqli("localhost", "root", "", "gestion_vente");
if($conn->connect_error){
    die("Erreur connexion DB : " . $conn->connect_error);
}

// 🕒 Bonjour ou Bonsoir
$heure = date("H");
$salutation = ($heure < 18) ? "Bonjour" : "Bonsoir";
?>



<!DOCTYPE html>
<html>
<head>
    <title>Chez Penny</title>
</head>
<body>

<h2><?= $salutation . " " . $userName ?> 👋</h2>
<header>
  <nav>
    <a href="index.php">Accueil</a>

    <?php if(in_array($userRole, [1,2,4,5,6,7,8,9,10])): ?>
        <a href="produits.php">Produits</a>
    <?php endif; ?>

    <?php if(in_array($userRole, [1,2,3,4,7,9,10])): ?>
        <a href="ventes.php">Ventes</a>
    <?php endif; ?>

    <?php if(in_array($userRole, [1,2,6,8,9])): ?>
        <a href="stocks.php">Stocks</a>
    <?php endif; ?>

    <?php if(in_array($userRole, [2,3,4,5,7,10])): ?>
        <a href="panier.php">Panier</a>
    <?php endif; ?>

    <a href="logout.php">Déconnexion</a>
</nav>  
</header>
<main>
    <section class="salutation">
        <h2><?= $salutation . " " . $userName ?> 👋</h2>
    </section>
    
</main>
</body>
</html>