<?php
# XIE Danvy et Franck Ni - Projet Site Vente Voitures
# Fichier : achatTraitement.php
# Description : Traitement des données du formulaire d'achat
# Dernière modification : 28/04/2025

error_reporting(E_ALL);
ini_set('display_errors', 1);

// ====================
// CONNEXION BASE DE DONNEES
// ====================
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "siteWeb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// ====================
// RECUPERATION & VALIDATION DES DONNEES
// ====================
$plaque = $_POST['plaque'];
$nom = htmlspecialchars($_POST['nom']);
$prenom = htmlspecialchars($_POST['prénom']);
$adresse = htmlspecialchars($_POST['adresse']);
$mail = filter_var($_POST['mail'], FILTER_VALIDATE_EMAIL);
$telephone = preg_match("/^[0-9]+$/", $_POST['telephone']) ? $_POST['telephone'] : null;
$carteBancaire = htmlspecialchars($_POST['cb']);

if (!$mail || !$telephone) {
    die("Erreur : Adresse e-mail ou téléphone invalide.");
}

// ====================
// PREPARATION REQUETE SQL
// ====================
$stmt = $conn->prepare("INSERT INTO client (plaqueImmatriculation, nom, prénom, adresse, mail, téléphone, carteBancaire) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("sssssss", $plaque, $nom, $prenom, $adresse, $mail, $telephone, $carteBancaire);

// ====================
// EXECUTION & REDIRECTION
// ====================
if ($stmt->execute()) {
    header("Location: achatConfirmation.html");
} else {
    die("Erreur SQL : " . $stmt->error);
}

// ====================
// FERMETURE CONNEXION
// ====================
$stmt->close();
$conn->close();
?>