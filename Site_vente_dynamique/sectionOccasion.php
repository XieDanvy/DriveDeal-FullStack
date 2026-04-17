<?php
# XIE Danvy et Franck Ni - Projet Site Vente Voitures
# Fichier : sectionOccasion.php
# Description : Page d'affichage des véhicules d'occasion
# Dernière modification : 28/04/2025
?>

<!DOCTYPE html>
<!-- 
  XIE Danvy et Ni Franck - Projet Site Vente Voitures
  Partie HTML : sectionOccasion.php 
-->
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="stylesheet_XieDanvy_YanisHuang.css">
        <title>Véhicules d'occasion</title>
    </head>

    <body>
        <!-- ==================== -->
        <!-- EN-TÊTE -->
        <!-- ==================== -->
        <div class="centre">
            <img class="image" src="https://upload.wikimedia.org/wikipedia/fr/thumb/2/2c/Universit%C3%A9_Panth%C3%A9on-Sorbonne_%28depuis_janvier_2015%29.svg/1599px-Universit%C3%A9_Panth%C3%A9on-Sorbonne_%28depuis_janvier_2015%29.svg.png?20161020031138" alt="Logo Université Paris 1">
        </div>
        
        <!-- ==================== -->
        <!-- NAVIGATION -->
        <!-- ==================== -->
        <nav>
            <ul>
                <li>
                    <a href="SiteVenteVoiture_XieDanvy_YanisHuang.php"><h2>Retour</h2></a>
                </li> 
            </ul>
        </nav>
        
        <!-- ==================== -->
        <!-- CONTENU PRINCIPAL -->
        <!-- ==================== -->
        <div class="centre">
            <h1>Vous souhaitez vendre votre véhicule ?</h1>
            <p>Vous êtes au parfait endroit !</p>
            <a class="button" href="venteOccasion.php">Mettre votre véhicule en vente</a>
            <br><br>
            
            <h1><u>Offres disponibles en occasion :</u></h1>
            
            <?php
            // ====================
            // CONNEXION BDD
            // ====================
            $conn = new mysqli("localhost", "root", "", "siteWeb");
            
            if ($conn->connect_error) {
                die("Échec de la connexion : " . $conn->connect_error);
            }
            
            // ====================
            // AFFICHAGE VEHICULES
            // ====================
            $sql = "SELECT * FROM occasion";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    ?>
                    <div class="profil">
                        <img src="<?= htmlspecialchars($row['image_url']) ?>" alt="Véhicule <?= htmlspecialchars($row['marque']) ?> <?= htmlspecialchars($row['modèle']) ?>">
                        <dl class="centre">
                            <dt><u><b><h2>Descriptif :</h2></b></u></dt>
                            <dd>
                                <ul>
                                    <h3><?= htmlspecialchars($row['marque']) ?> <?= htmlspecialchars($row['modèle']) ?></h3>
                                    <li>Plaque : <?= htmlspecialchars($row['plaqueImmatriculation']) ?></li>
                                    <li>Date de circulation : <?= htmlspecialchars($row['dateCirculation']) ?></li>
                                    <li>Carburant : <?= htmlspecialchars($row['carburant']) ?></li>
                                    <li>Kilométrage : <?= number_format($row['kilometrage'], 0, ',', ' ') ?> km</li>
                                    <li>Prix : <?= number_format($row['prix'], 0, ',', ' ') ?> €</li>
                                </ul>
                                <br><br>
                                <a class="bouton" href="essai.php?plaque=<?= urlencode($row['plaqueImmatriculation']) ?>">Réservez un essai</a>
                                <a class="button" href="achatOccasion.php?plaque=<?= urlencode($row['plaqueImmatriculation']) ?>">Achetez maintenant</a>
                            </dd>
                        </dl>
                    </div>
                    <br><br><br><br>
                    <?php
                }
            } else {
                echo "<p>Aucune annonce disponible pour le moment.</p>";
            }
            
            $conn->close();
            ?>
        </div>
        
        <!-- ==================== -->
        <!-- PIED DE PAGE -->
        <!-- ==================== -->
        <footer>
            <p>&copy; Xie Danvy & Yanis Huang</p>
            <p>07.99.99.99.99</p>
            <a href="mailto:contact@ventevoiture.com">Contact par mail</a>
        </footer>
        <?php include 'commentaire.php'; ?>
    </body>
</html>