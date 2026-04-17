<?php
# XIE Danvy et Franck Ni - Projet Site Vente Voitures
# Fichier : ajoutPanier.php
# Description : Gestion de l'ajout de véhicules au panier
# Dernière modification : 28/04/2025

session_start();

// ====================
// VERIFICATION CONNEXION
// ====================
if (!isset($_SESSION['utilisateur'])) {
    header("Location: connexion.php");
    exit();
}

// ====================
// GESTION DU PANIER
// ====================
if (isset($_GET['plaque'])) {
    $plaque = $_GET['plaque'];

    // Initialisation du panier si inexistant
    if (!isset($_SESSION['panier'])) {
        $_SESSION['panier'] = [];
    }

    // Ajout de la plaque au panier (sans doublon)
    if (!in_array($plaque, $_SESSION['panier'])) {
        $_SESSION['panier'][] = $plaque;
    }
}

// ====================
// REDIRECTION
// ====================
header("Location: panier.php");
exit();
?>