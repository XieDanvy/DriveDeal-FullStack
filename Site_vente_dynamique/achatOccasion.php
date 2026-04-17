<?php
# XIE Danvy et Franck Ni - Projet Site Vente Voitures
# Fichier : achatOccasion.php
# Description : Page de finalisation d'achat d'un véhicule d'occasion
# Dernière modification : 28/04/2025
?>

<!DOCTYPE html>
<!-- 
  XIE Danvy et Ni Franck - Projet Site Vente Voitures
  Partie HTML : achatOccasion.php 
-->
<html lang="fr">
    <head>
        <title>Page d'achat de voiture d'occasion</title>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="stylesheet_XieDanvy_YanisHuang.css">
    </head>
    <body>
        <!-- ==================== -->
        <!-- BARRE DE NAVIGATION -->
        <!-- ==================== -->
        <nav>
            <ul>
                <li>
                    <!-- Lien de retour vers l'accueil -->
                    <a href="SiteVenteVoiture_XieDanvy_YanisHuang.php">
                        <h2>Retour</h2>
                    </a>
                </li> 
            </ul>
        </nav>
        
        <!-- ==================== -->
        <!-- FORMULAIRE D'ACHAT -->
        <!-- ==================== -->
        <form method="POST" action="achatOccasionTraitement.php">
            <!-- Champ caché sécurisé pour la plaque -->
            <input type="hidden" name="plaque" value="<?php 
                echo isset($_GET['plaque']) ? htmlspecialchars($_GET['plaque']) : ''; 
            ?>">

            <!-- ======================== -->
            <!-- INFORMATIONS PERSONNELLES -->
            <!-- ======================== -->
            <div class="form-section">
                <h3>Informations client</h3>
                
                <label for="nom">Nom: </label>
                <input type="text" id="nom" name="nom" required>
                
                <label for="prénom">Prénom: </label>
                <input type="text" id="prénom" name="prénom" required>
                
                <label for="adresse">Adresse: </label>
                <input type="text" id="adresse" name="adresse" required>
                
                <label for="mail">Email: </label>
                <input type="email" id="mail" name="mail" required>
                
                <label for="telephone">Téléphone: </label>
                <input type="tel" id="telephone" name="telephone" 
                       pattern="[0-9]{10}" 
                       title="10 chiffres sans espaces (ex: 0612345678)" 
                       required>
            </div>

            <!-- ==================== -->
            <!-- PAIEMENT -->
            <!-- ==================== -->
            <div class="form-section">
                <h3>Paiement</h3>
                
                <label for="cb">Numéro de carte bancaire: </label>
                <input type="text" id="cb" name="cb" 
                       pattern="[0-9]{16}"
                       title="16 chiffres sans espaces"
                       required>
                       
                <p class="info-paiement">
                    <small>Paiement sécurisé SSL</small>
                </p>
            </div>

            <!-- ==================== -->
            <!-- VALIDATION -->
            <!-- ==================== -->
            <div class="button">
                <button type="submit">Confirmer l'achat</button>
            </div>
        </form>
    </body>
</html>