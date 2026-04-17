<?php
# XIE Danvy et Franck Ni - Projet Site Vente Voitures
# Fichier : essai.php
# Description : Page de réservation d'un essai de véhicule
# Dernière modification : 28/04/2025
?>

<!DOCTYPE html>
<!-- 
  XIE Danvy et Ni Franck - Projet Site Vente Voitures
  Partie HTML : essai.php 
-->
<html>
    <head>
        <title>Réservez un essai</title>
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
                    <a href="SiteVenteVoiture_XieDanvy_YanisHuang.php">
                        <h2>Retour</h2>
                    </a>
                </li> 
            </ul>
        </nav>
        
        <!-- ==================== -->
        <!-- FORMULAIRE DE RESERVATION -->
        <!-- ==================== -->
        <form method="POST" action="essaiTraitement.php">
            <!-- Champ caché pour la plaque du véhicule -->
            <input type="hidden" name="plaque" value="<?php echo htmlspecialchars($_GET['plaque']); ?>">

            <!-- ==================== -->
            <!-- INFORMATIONS PERSONNELLES -->
            <!-- ==================== -->
            <div class="form-section">
                <h3>Vos coordonnées</h3>
                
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

            <!-- ==================== -->
            <!-- DETAILS DE L'ESSAI -->
            <!-- ==================== -->
            <div class="form-section">
                <h3>Détails de l'essai</h3>
                
                <label for="date">Date de l'essai: </label>
                <input type="date" name="date" id="date" min="<?php echo date('Y-m-d'); ?>" required>
                
                <label for="concessionnaire">Concessionnaire: </label>
                <input type="text" name="concessionnaire" id="concessionnaire" required>
            </div>

            <!-- ==================== -->
            <!-- VALIDATION -->
            <!-- ==================== -->
            <div class="button">
                <button type="submit">Réserver l'essai</button>
            </div>
        </form>
    </body>
</html>