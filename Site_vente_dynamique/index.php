<?php
# XIE Danvy et Franck Ni - Projet Site Vente Voitures
# Fichier : header.php
# Description : En-tête du site avec gestion de session utilisateur
# Dernière modification : 28/04/2025

// ====================
// GESTION DE SESSION
// ====================
session_start();
require 'db.php';  // Fichier de connexion à la base de données
?>

<!DOCTYPE html>
<!-- 
  XIE Danvy et Ni Franck - Projet Site Vente Voitures
  Partie HTML : header.php 
-->
<header>
    <div class="centre">
        <!-- Logo -->
        <img class="image" src="chemin_vers_logo.png" alt="Logo Paris 1">
        
        <!-- ==================== -->
        <!-- BOUTONS UTILISATEUR -->
        <!-- ==================== -->
        <div class="user-buttons" style="margin-top:10px;">
            <?php
            // Vérification de la session utilisateur
            if (isset($_SESSION['utilisateur'])) {
                echo '<a class="button" href="panier.php">Voir Panier</a>';
                echo '<a class="button" href="deconnexion.php">Déconnexion</a>';
            } else {
                echo '<a class="button" href="connexion.php">Connexion</a>';
            }
            ?>
        </div>
    </div>
</header>