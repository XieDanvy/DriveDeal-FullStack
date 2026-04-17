<?php
# XIE Danvy et Franck Ni - Projet Site Vente Voitures
# Fichier : achatOccasionTraitement.php
# Description : Traitement de la suppression d'un véhicule d'occasion après achat
# Dernière modification : 28/04/2025

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ====================
    // CONNEXION BDD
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
    // TRAITEMENT DONNEES
    // ====================
    $plaque = htmlspecialchars($_POST['plaque']);

    // ====================
    // REQUETE SQL
    // ====================
    $sql = "DELETE FROM occasion WHERE plaqueImmatriculation = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $plaque);

    if ($stmt->execute()) {
        header("Location: achatConfirmation.html");
    } else {
        echo "Erreur lors de la suppression : " . $conn->error;
    }

    // ====================
    // FERMETURE CONNEXION
    // ====================
    $stmt->close();
    $conn->close();
}
?>