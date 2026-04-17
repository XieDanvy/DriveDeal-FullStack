<?php
# XIE Danvy et Franck Ni - Projet Site Vente Voitures
# Fichier : inscription.php
# Description : Page d'inscription des utilisateurs
# Dernière modification : 28/04/2025

session_start();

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
// TRAITEMENT FORMULAIRE
// ====================
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $motdepasse = trim($_POST['motdepasse']);

    if (!empty($email) && !empty($motdepasse)) {
        // Vérification existence utilisateur
        $stmt = $conn->prepare("SELECT id FROM utilisateur WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = "Cet email est déjà utilisé.";
        } else {
            // Création du compte
            $hash = password_hash($motdepasse, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO utilisateur (email, motdepasse) VALUES (?, ?)");
            $stmt->bind_param("ss", $email, $hash);
            
            if ($stmt->execute()) {
                $message = "Compte créé avec succès. <a href='connexion.php'>Connectez-vous</a>";
            } else {
                $message = "Erreur lors de l'inscription : " . $conn->error;
            }
        }
        $stmt->close();
    } else {
        $message = "Veuillez remplir tous les champs.";
    }
}
$conn->close();
?>

<!DOCTYPE html>
<!-- 
  XIE Danvy et Ni Franck - Projet Site Vente Voitures
  Partie HTML : inscription.php 
-->
<html lang="fr">
    <head>
        <title>Inscription</title>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="stylesheet_XieDanvy_YanisHuang.css">
    </head>
    <body>
        <!-- ==================== -->
        <!-- EN-TÊTE -->
        <!-- ==================== -->
        <header>
            <nav>
                <ul>
                    <li><a href="SiteVenteVoiture_XieDanvy_YanisHuang.php">Accueil</a></li>
                </ul>
            </nav>
        </header>

        <!-- ==================== -->
        <!-- FORMULAIRE INSCRIPTION -->
        <!-- ==================== -->
        <div class="centre">
            <h1>Inscription</h1>
            <form action="" method="post">
                <div class="form-group">
                    <input type="email" name="email" placeholder="Email" required>
                </div>
                <div class="form-group">
                    <input type="password" name="motdepasse" placeholder="Mot de passe" minlength="8" required>
                </div>
                <button type="submit" class="button">S'inscrire</button>
            </form>
            
            <!-- ==================== -->
            <!-- MESSAGES -->
            <!-- ==================== -->
            <div class="message"><?php echo $message; ?></div>
            
            <p>Déjà inscrit ? <a href="connexion.php">Connectez-vous</a></p>
        </div>
    </body>
</html>