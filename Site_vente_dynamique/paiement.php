<?php
# XIE Danvy et Franck Ni - Projet Site Vente Voitures
# Fichier : traitement_paiement.php
# Description : Traitement de la finalisation de commande et paiement
# Dernière modification : 28/04/2025

// ====================
// VERIFICATION SESSION
// ====================
session_start();
if (!isset($_SESSION['utilisateur'])) {
    header("Location: connexion.php");
    exit();
}

// ====================
// CONNEXION BDD
// ====================
$conn = new mysqli("localhost", "root", "", "siteWeb");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

try {
    // ====================
    // VERIFICATION CHAMP QUANTITE
    // ====================
    $result = $conn->query("SHOW COLUMNS FROM voiture LIKE 'quantite'");
    if ($result->num_rows == 0) {
        throw new Exception("Le système de gestion des stocks n'est pas configuré correctement");
    }

    // ====================
    // PREPARATION COMMANDE
    // ====================
    $utilisateur_id = $_SESSION['utilisateur'];
    $produits = implode(",", $_SESSION['panier']);
    $total = 0;

    // Calcul du total
    foreach ($_SESSION['panier'] as $plaque) {
        $stmt = $conn->prepare("SELECT prix FROM voiture WHERE plaqueImmatriculation = ?");
        $stmt->bind_param("s", $plaque);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 0) {
            throw new Exception("Véhicule non trouvé: $plaque");
        }
        
        $total += $result->fetch_assoc()['prix'];
        $stmt->close();
    }

    // ====================
    // TRANSACTION
    // ====================
    $conn->begin_transaction();

    // Insertion commande
    $sql = $conn->prepare("INSERT INTO commandes (utilisateur_id, produits, total, date_commande) 
                          VALUES (?, ?, ?, NOW())");
    $sql->bind_param("iss", $utilisateur_id, $produits, $total);
    $sql->execute();

    // Mise à jour stock
    foreach ($_SESSION['panier'] as $plaque) {
        $stmt = $conn->prepare("UPDATE voiture SET quantite = quantite - 1 
                               WHERE plaqueImmatriculation = ? AND quantite > 0");
        $stmt->bind_param("s", $plaque);
        $stmt->execute();
        
        if ($stmt->affected_rows == 0) {
            throw new Exception("Stock insuffisant ou véhicule non trouvé: $plaque");
        }
        $stmt->close();
    }

    // ====================
    // FINALISATION
    // ====================
    $conn->commit();
    $sql->close();
    unset($_SESSION['panier']);
    header("Location: confirmation_paiement.php");
    exit();

} catch (Exception $e) {
    $conn->rollback();
    die("Erreur lors du paiement : " . $e->getMessage());
} finally {
    $conn->close();
}
?>