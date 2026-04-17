<?php
# XIE Danvy et Franck Ni - Projet Site Vente Voitures
# Fichier : essaiTraitement.php
# Description : Traitement du formulaire de réservation d'essai
# Dernière modification : 28/04/2025

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Connexion BDD
$conn = new mysqli("localhost", "root", "", "siteWeb");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Récupération données
$plaque = $_POST['plaque'];
$nom = htmlspecialchars($_POST['nom']);
$prenom = htmlspecialchars($_POST['prénom']);
$adresse = htmlspecialchars($_POST['adresse']);
$mail = filter_var($_POST['mail'], FILTER_VALIDATE_EMAIL);
$telephone = preg_match("/^[0-9]{10}$/", $_POST['telephone']) ? $_POST['telephone'] : null;
$date = $_POST['date'];
$concessionnaire = htmlspecialchars($_POST['concessionnaire']);

// Validation
if (!$mail || !$telephone || empty($date)) {
    die("Erreur : Veuillez vérifier :
        - Email valide
        - Téléphone (10 chiffres)
        - Date de réservation");
}

// Requête SQL
$stmt = $conn->prepare("INSERT INTO réservation 
                       (plaqueImmatriculation, nom, prénom, adresse, mail, téléphone, date, concessionnaire) 
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("ssssssss", $plaque, $nom, $prenom, $adresse, $mail, $telephone, $date, $concessionnaire);

// Exécution
if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    header("Location: essaiConfirmation.html");
    exit();
} else {
    $error = $stmt->error;
    $stmt->close();
    $conn->close();
    die("Erreur SQL : " . $error);
}
?>