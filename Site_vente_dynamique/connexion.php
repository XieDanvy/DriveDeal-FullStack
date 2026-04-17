<?php
# XIE Danvy et Franck Ni - Projet Site Vente Voitures
# Fichier : connexion.php
# Description : Page de connexion utilisateur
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
        $stmt = $conn->prepare("SELECT id, motdepasse FROM utilisateur WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($motdepasse, $user['motdepasse'])) {
                $_SESSION['utilisateur'] = $user['id'];
                header("Location: SiteVenteVoiture_XieDanvy_YanisHuang.php");
                exit();
            } else {
                $message = "Mot de passe incorrect.";
            }
        } else {
            $message = "Email inconnu.";
        }
    } else {
        $message = "Veuillez remplir tous les champs.";
    }
}
?>

<!DOCTYPE html>
<!-- 
  XIE Danvy et Ni Franck - Projet Site Vente Voitures
  Partie HTML : connexion.php 
-->
<html lang="fr">
    <head>
        <title>Connexion</title>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="stylesheet_XieDanvy_YanisHuang.css">
    </head>
    <body>
        <!-- ==================== -->
        <!-- EN-TÊTE DE PAGE -->
        <!-- ==================== -->
        <header>
            <nav>
                <ul>
                    <li><a href="SiteVenteVoiture_XieDanvy_YanisHuang.php">Accueil</a></li>
                </ul>
            </nav>
        </header>

        <!-- ==================== -->
        <!-- FORMULAIRE CONNEXION -->
        <!-- ==================== -->
        <div class="centre">
            <h1>Connexion</h1>
            <form action="" method="post">
                <div class="form-group">
                    <input type="email" name="email" placeholder="Email" required>
                </div>
                <div class="form-group">
                    <input type="password" name="motdepasse" placeholder="Mot de passe" required>
                </div>
                <button type="submit">Se connecter</button>
            </form>
            <?php if (!empty($message)): ?>
                <p class="message"><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>
        </div>
    </body>
</html>