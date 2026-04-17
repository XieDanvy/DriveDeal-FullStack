<?php
# XIE Danvy et Franck Ni - Projet Site Vente Voitures
# Fichier : venteOccasion.php
# Description : Traitement du paiement
# Dernière modification : 28/04/2025
session_start();
if (!isset($_SESSION['utilisateur'])) {
    header("Location: connexion.php");
    exit();
}

// 1. Connexion BDD
$conn = new mysqli("localhost", "root", "", "siteWeb");
if ($conn->connect_error) die("Erreur de connexion : " . $conn->connect_error);

// 2. Préparation des variables pour bind_param()
$utilisateur_id = $_SESSION['utilisateur'];
$liste_produits = implode(",", $_SESSION['panier']);

// Calcul du total (à adapter selon votre structure)
$total = 0;
foreach ($_SESSION['panier'] as $plaque) {
    $stmt = $conn->prepare("SELECT prix FROM voiture WHERE plaqueImmatriculation = ?");
    $stmt->bind_param("s", $plaque);
    $stmt->execute();
    $result = $stmt->get_result();
    $total += $result->fetch_assoc()['prix'];
}

// 3. Enregistrement avec variables
$sql = $conn->prepare("INSERT INTO commandes (utilisateur_id, produits, total) VALUES (?, ?, ?)");
$sql->bind_param("iss", $utilisateur_id, $liste_produits, $total); // Utilisation des variables
$sql->execute();

// 4. Mise à jour des stocks (exemple)
foreach ($_SESSION['panier'] as $plaque) {
    $conn->query("UPDATE voiture SET quantite = quantite - 1 WHERE plaqueImmatriculation = '$plaque'");
}

// 5. Nettoyage + redirection
unset($_SESSION['panier']);
header("Location: confirmation_paiement.php");
exit();
?>