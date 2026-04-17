<?php
# XIE Danvy et Franck Ni - Projet Site Vente Voitures
# Fichier : deconnexion.php
# Description : Traitement de la déconnexion utilisateur
# Dernière modification : 28/04/2025

// ====================
// DESTRUCTION SESSION
// ====================
session_start();          // Démarre la session (si pas déjà active)
session_destroy();       // Supprime toutes les données de session

// ====================
// REDIRECTION
// ====================
header("Location: connexion.php");  // Redirige vers la page de connexion
exit();                            // Arrête immédiatement le script
?>