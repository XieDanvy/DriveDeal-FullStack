<?php
# XIE Danvy et Franck Ni - Projet Site Vente Voitures
# Fichier : ajoutOccasion.php
# Description : Traitement de l'ajout d'un véhicule d'occasion
# Dernière modification : 28/04/2025

// ====================
// TRAITEMENT DU FORMULAIRE
// ====================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // ====================
    // CONNEXION À LA BASE DE DONNÉES
    // ====================
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "siteWeb";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Échec de la connexion : " . $conn->connect_error);
    }

    // ====================
    // RÉCUPÉRATION ET SÉCURISATION DES DONNÉES
    // ====================
    $plaque = htmlspecialchars($_POST['plaqueImmatriculation']);
    $marque = htmlspecialchars($_POST['marque']);
    $modele = htmlspecialchars($_POST['modele']);
    $carburant = htmlspecialchars($_POST['carburant']);
    $dateCirculation = $_POST['dateCirculation'];
    $kilometrage = htmlspecialchars($_POST['kilometrage']);
    $prix = htmlspecialchars($_POST['prix']);
    $image = htmlspecialchars($_POST['image']);

    // ====================
    // REQUÊTE PRÉPARÉE (plus sécurisée)
    // ====================
    $stmt = $conn->prepare("INSERT INTO occasion 
                          (plaqueImmatriculation, marque, modèle, carburant, dateCirculation, kilometrage, prix, image_url)
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->bind_param("ssssssss", $plaque, $marque, $modele, $carburant, $dateCirculation, $kilometrage, $prix, $image);

    // ====================
    // EXÉCUTION ET REDIRECTION
    // ====================
    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header("Location: sectionOccasion.php");
        exit();
    } else {
        echo "Erreur : " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>