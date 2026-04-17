<?php
# XIE Danvy et Franck Ni - Projet Site Vente Voitures
# Fichier : venteOccasion.php
# Description : Formulaire de mise en vente d'un véhicule d'occasion
# Dernière modification : 28/04/2025
?>

<!DOCTYPE html>
<!-- 
  XIE Danvy et Ni Franck - Projet Site Vente Voitures
  Partie HTML : venteOccasion.php 
-->
<html lang="fr">
    <head>
        <title>Mise en vente de véhicule</title>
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
                    <a href="sectionOccasion.php">
                        <h2>Retour</h2>
                    </a>
                </li> 
            </ul>
        </nav>
        
        <!-- ==================== -->
        <!-- FORMULAIRE DE VENTE -->
        <!-- ==================== -->
        <form method="POST" action="occasionFormulaire.php">
            <div class="form-section">
                <h3>Informations véhicule</h3>
                
                <label for="plaqueImmatriculation">Plaque d'immatriculation: </label>
                <input type="text" id="plaqueImmatriculation" name="plaqueImmatriculation" 
                       pattern="[A-Za-z0-9]{1,10}" 
                       title="Format : 1 à 10 caractères alphanumériques" required>
                
                <label for="marque">Marque: </label>
                <input type="text" id="marque" name="marque" required>
                
                <label for="modele">Modèle: </label>
                <input type="text" id="modele" name="modele" required>
                
                <label for="carburant">Carburant: </label>
                <select id="carburant" name="carburant" required>
                    <option value="">-- Sélectionnez --</option>
                    <option value="Essence">Essence</option>
                    <option value="Diesel">Diesel</option>
                    <option value="Hybride">Hybride</option>
                    <option value="Électrique">Électrique</option>
                </select>
                
                <label for="dateCirculation">Date de mise en circulation: </label>
                <input type="date" id="dateCirculation" name="dateCirculation" 
                       max="<?= date('Y-m-d') ?>" required>
                
                <label for="kilometrage">Kilométrage: </label>
                <input type="number" id="kilometrage" name="kilometrage" 
                       min="0" max="500000" step="1000" required>
                
                <label for="prix">Prix (€): </label>
                <input type="number" id="prix" name="prix" 
                       min="500" step="50" required>
                
                <label for="image">URL de la photo: </label>
                <input type="url" id="image" name="image" 
                       placeholder="https://example.com/image.jpg" required>
            </div>

            <!-- ==================== -->
            <!-- VALIDATION -->
            <!-- ==================== -->
            <div class="button">
                <button type="submit">Publier l'annonce</button>
            </div>
        </form>
    </body>
</html>