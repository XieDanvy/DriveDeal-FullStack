<?php
# XIE Danvy et Franck Ni - Projet Site Vente Voitures
# Fichier : achatConfirmation.php
# Description : Page de confirmation d'achat
# Dernière modification : 28/04/2025

session_start();
if (!isset($_SESSION['utilisateur'])) {
    header("Location: connexion.php");
    exit();
}
?>

<!DOCTYPE html>
<!-- 
  XIE Danvy et Ni Franck - Projet Site Vente Voitures
  Partie HTML : achatConfirmation.php 
-->
<html>
    <head>
        <title>Confirmation de paiement</title>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="stylesheet_XieDanvy_YanisHuang.css">
    </head>
    <body>
        <!-- ==================== -->
        <!-- CONTENU PRINCIPAL -->
        <!-- ==================== -->
        <div class="centre">
            <h1>✅ Paiement accepté !</h1>
            <p>Votre commande a bien été enregistrée.</p>
            
            <!-- ==================== -->
            <!-- BOUTON HISTORIQUE -->
            <!-- ==================== -->
            <a href="historique.php" class="button">Voir mon historique</a>
        </div>
    </body>
</html>