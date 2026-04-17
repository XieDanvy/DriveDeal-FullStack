<?php
# XIE Danvy et Franck Ni - Projet Site Vente Voitures
# Fichier : achat.php
# Description : Page de finalisation d'achat d'un véhicule
# Dernière modification : 28/04/2025
?>

<!DOCTYPE html>
<!-- 
  XIE Danvy et Ni Franck - Projet Site Vente Voitures
  Partie HTML : achat.php 
-->
<html>
    <head>
        <title>Page d'achat</title>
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
        <form method="POST" action="achatTraitement.php">
        
            <!-- Champ caché pour transmettre la plaque du véhicule -->
            <input type="hidden" name="plaque" value="<?php 
                // Sécurisation de l'affichage avec htmlspecialchars
                echo htmlspecialchars($_GET['plaque']); 
            ?>">

            <!-- Section informations personnelles -->
            <div class="form-section">
                <h3>Informations personnelles</h3>
                
                <label for="nom">Nom: </label>
                <input type="text" id="nom" name="nom" required>
                
                <label for="prénom">Prénom: </label>
                <input type="text" name="prénom" id="prénom" required>
                
                <label for="adresse">Adresse: </label>
                <input type="text" name="adresse" id="adresse" required>
                
                <label for="mail">Email: </label>
                <input type="email" name="mail" id="mail" required>
                
                <label for="telephone">Téléphone: </label>
                <input type="tel" name="telephone" id="telephone" 
                       pattern="[0-9]{10}" 
                       title="10 chiffres sans espaces (ex: 0612345678)" 
                       required>
            </div>

            <!-- Section paiement -->
            <div class="form-section">
                <h3>Informations de paiement</h3>
                
                <label for="cb">Numéro de carte bancaire: </label>
                <input type="text" name="cb" id="cb" 
                       pattern="[0-9]{16}" 
                       title="16 chiffres sans espaces"
                       required>
                
                <!-- En production, utiliser un système de paiement sécurisé -->
                <p class="info-paiement">
                    <small>Les paiements sont sécurisés via notre partenaire bancaire</small>
                </p>
            </div>

            <!-- Bouton de soumission -->
            <div class="button">
                <button type="submit">Acheter</button>
            </div>
        </form>

    </body>
</html>