<?php
# XIE Danvy et Franck Ni - Projet Site Vente Voitures
# Fichier : venteOccasion.php
# Description : Historique panier
# Dernière modification : 28/04/2025
session_start();
if (!isset($_SESSION['utilisateur'])) {
    header("Location: connexion.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "siteWeb");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Historique des commandes</title>
    <link rel="stylesheet" href="stylesheet_XieDanvy_YanisHuang.css">
    <style>
        .commande-card {
            border: 1px solid #e1e1e1;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
            background: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .commande-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        .produit-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px dashed #f0f0f0;
        }
        .total-commande {
            font-weight: bold;
            text-align: right;
            margin-top: 15px;
            font-size: 1.1em;
        }
        .date-commande {
            color: #666;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="SiteVenteVoiture_XieDanvy_YanisHuang.php">Accueil</a></li>
                <li><a href="panier.php">Panier</a></li>
            </ul>
        </nav>
    </header>

    <div class="centre">
        <h1>Votre historique de commandes</h1>
        
        <?php
        $utilisateur_id = $_SESSION['utilisateur'];
        $sql = $conn->prepare("SELECT id, produits, total, date_commande FROM commandes WHERE utilisateur_id = ? ORDER BY date_commande DESC");
        $sql->bind_param("i", $utilisateur_id);
        $sql->execute();
        $result = $sql->get_result();

        if ($result->num_rows > 0) {
            while ($commande = $result->fetch_assoc()) {
                echo '<div class="commande-card">';
                echo '<div class="commande-header">';
                echo '<h3>Commande #' . $commande['id'] . '</h3>';
                echo '<span class="date-commande">' . date('d/m/Y H:i', strtotime($commande['date_commande'])) . '</span>';
                echo '</div>';
                
                echo '<div class="produits-list">';
                $plaques = explode(",", $commande['produits']);
                foreach ($plaques as $plaque) {
                    $stmt = $conn->prepare("SELECT marque, modele, prix FROM voiture WHERE plaqueImmatriculation = ?");
                    $stmt->bind_param("s", $plaque);
                    $stmt->execute();
                    $voiture = $stmt->get_result()->fetch_assoc();
                    
                    echo '<div class="produit-item">';
                    echo '<span>' . $voiture['marque'] . ' ' . $voiture['modele'] . '</span>';
                    echo '<span>' . number_format($voiture['prix'], 2) . ' €</span>';
                    echo '</div>';
                }
                
                echo '<div class="total-commande">';
                echo 'Total : ' . number_format($commande['total'], 2) . ' €';
                echo '</div>';
                echo '</div>';
            }
        } else {
            echo '<p>Vous n\'avez pas encore passé de commande.</p>';
            echo '<a href="SiteVenteVoiture_XieDanvy_YanisHuang.php" class="button">Parcourir nos véhicules</a>';
        }
        
        $conn->close();
        ?>
    </div>
</body>
</html>