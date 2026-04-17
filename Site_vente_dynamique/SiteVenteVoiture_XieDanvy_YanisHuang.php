<?php
# XIE Danvy et Franck Ni - Projet Site Vente Voitures
# Fichier : SiteVenteVoiture_XieDanvy_YanisHuang.php
# Description : Page d'accueil du site de vente de voitures
# Dernière modification : 28/04/2025

// ====================
// INITIALISATION
// ====================
session_start();

// ====================
// CONNEXION BDD
// ====================
$conn = new mysqli("localhost", "root", "", "siteWeb");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<!-- 
  XIE Danvy et Ni Franck - Projet Site Vente Voitures
  Partie HTML : SiteVenteVoiture_XieDanvy_YanisHuang.php 
-->
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="stylesheet_XieDanvy_YanisHuang.css">
    <title>Site de vente de voitures</title>
</head>
<!-- Section Commentaires -->
<body>
    <!-- ==================== -->
    <!-- EN-TÊTE -->
    <!-- ==================== -->
    <header>
        <div class="centre">
            <img class="image" src="https://upload.wikimedia.org/wikipedia/fr/thumb/2/2c/Universit%C3%A9_Panth%C3%A9on-Sorbonne_%28depuis_janvier_2015%29.svg/1599px-Universit%C3%A9_Panth%C3%A9on-Sorbonne_%28depuis_janvier_2015%29.svg.png?20161020031138" alt="Logo Université Paris 1">
        </div>
        
        <!-- ==================== -->
        <!-- NAVIGATION -->
        <!-- ==================== -->
        <nav>
            <ul class="nav-container">
                <li><a href="#accueil">Accueil</a></li>
                <?php
                // Récupération des marques distinctes
                $sql_marques = "SELECT DISTINCT marque FROM voiture";
                $result_marques = $conn->query($sql_marques);
                
                while($row_marque = $result_marques->fetch_assoc()) {
                    echo '<li><a href="#' . htmlspecialchars($row_marque['marque']) . '">' . 
                         htmlspecialchars($row_marque['marque']) . '</a></li>';
                }
                ?>
                <li><a href="sectionOccasion.php">Occasion</a></li>
                
                <div class="user-actions">
                    <?php if (isset($_SESSION['utilisateur'])): ?>
                        <a class="button" href="panier.php">Panier</a>
                        <a class="button" href="deconnexion.php">Déconnexion</a>
                    <?php else: ?>
                        <a class="button" href="connexion.php">Connexion</a>
                        <a class="button" href="inscription.php">Inscription</a>
                    <?php endif; ?>
                </div>
            </ul>
        </nav>
    </header>

    <!-- ==================== -->
    <!-- SECTION ACCUEIL -->
    <!-- ==================== -->
    <section id="accueil" class="centre">
        <h1><u>Bienvenue sur notre site de vente de voitures</u></h1>
        <p>Nous sommes spécialisés dans la vente de voitures neuves de qualité.</p>
    </section>

    <!-- ==================== -->
    <!-- LISTE DES VEHICULES -->
    <!-- ==================== -->
    <?php
    $sql_voitures = "SELECT * FROM voiture";
    $result_voitures = $conn->query($sql_voitures);
    
    if ($result_voitures->num_rows > 0) {
        // Organisation par marque
        $voitures_par_marque = [];
        
        while($voiture = $result_voitures->fetch_assoc()) {
            $voitures_par_marque[$voiture['marque']][] = $voiture;
        }
        
        // Affichage par marque
        foreach ($voitures_par_marque as $marque => $voitures) {
            echo '<section id="' . htmlspecialchars($marque) . '" class="centre">';
            echo '<h1><u>Gamme ' . htmlspecialchars($marque) . '</u></h1>';
            echo '</section>';
            
            foreach ($voitures as $v) {
                echo '<div class="profil">';
                echo '<img class="image_voiture" src="' . htmlspecialchars($v['image_url']) . 
                     '" alt="' . htmlspecialchars($v['marque']) . ' ' . htmlspecialchars($v['modele']) . '">';
                echo '<dl class="centre">';
                echo '<dt><u><b><h2>Descriptif</h2></b></u></dt>';
                echo '<dd>';
                echo '<ul>';
                echo '<li>Plaque : ' . htmlspecialchars($v['plaqueImmatriculation']) . '</li>';
                echo '<li>Modèle : ' . htmlspecialchars($v['modele']) . '</li>';
                echo '<li>Carburant : ' . htmlspecialchars($v['carburant']) . '</li>';
                echo '<li>Prix : ' . number_format($v['prix'], 0, ',', ' ') . ' €</li>';
                echo '</ul>';
                
                echo '<div class="action-buttons">';
                echo '<a class="bouton" href="essai.php?plaque=' . urlencode($v['plaqueImmatriculation']) . 
                     '">Réserver un essai</a>';
                echo '<a class="button" href="achat.php?plaque=' . urlencode($v['plaqueImmatriculation']) . 
                     '">Acheter</a>';
                echo '<a class="button" href="ajouter_panier.php?plaque=' . urlencode($v['plaqueImmatriculation']) . 
                     '">Panier</a>';
                echo '</div>';
                
                echo '</dd></dl></div>';
                echo '<div class="spacer"></div>';
            }
        }
    } else {
        echo '<p class="centre">Aucun véhicule disponible actuellement.</p>';
    }
    
    $conn->close();
    ?>

    <!-- ==================== -->
    <!-- PIED DE PAGE -->
    <!-- ==================== -->
    <footer>
        <p>&copy; Xie Danvy & Yanis Huang - Tous droits réservés</p>
        <p>Contact : 07.99.99.99.99</p>
        <a href="mailto:contact@ventevoiture.com">contact@ventevoiture.com</a>
    </footer>
    <?php include 'commentaire.php'; ?>
</body>
</html>