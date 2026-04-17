<?php
# XIE Danvy et Franck Ni - Projet Site Vente Voitures
# Fichier : [Nom du fichier].php  
# Description : Connexion à la base de données MySQL
# Dernière modification : 28/04/2025

// ====================
// CONFIGURATION BDD
// ====================
$servername = "localhost";  // Serveur MySQL (local)
$username = "root";         // Identifiant MySQL 
$password = "";             // Mot de passe MySQL
$dbname = "siteWeb";        // Nom de la base de données

// ==================== 
// INITIALISATION CONNEXION
// ====================
$conn = new mysqli($servername, $username, $password, $dbname);

// ====================
// GESTION DES ERREURS
// ====================
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error); 
    // Arrête le script et affiche l'erreur si échec
}
?>