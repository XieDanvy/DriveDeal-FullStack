<?php
# XIE Danvy et Franck Ni - Projet Site Vente Voitures
# Fichier : panier.php
# Description : Affichage du panier utilisateur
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

// ====================
// VERIFICATION CONNEXION
// ====================
if (!isset($_SESSION['utilisateur'])) {
    header("Location: connexion.php");
    exit();
}
?>

<!DOCTYPE html>
<!-- 
  XIE Danvy et Ni Franck - Projet Site Vente Voitures
  Partie HTML : panier.php 
-->
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Panier</title>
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
                <li><a href="deconnexion.php">Déconnexion</a></li>
            </ul>
        </nav>
    </header>

    <!-- ==================== -->
    <!-- CONTENU PRINCIPAL -->
    <!-- ==================== -->
    <div class="centre">
        <h1>Votre Panier</h1>

        <?php
        // ====================
        // AFFICHAGE DU PANIER
        // ====================
        if (isset($_SESSION['panier']) && count($_SESSION['panier']) > 0) {
            $total = 0;
            
            foreach ($_SESSION['panier'] as $plaque) {
                $sql = $conn->prepare("SELECT * FROM voiture WHERE plaqueImmatriculation = ?");
                $sql->bind_param("s", $plaque);
                $sql->execute();
                $result = $sql->get_result();

                if ($result->num_rows > 0) {
                    $voiture = $result->fetch_assoc();
                    $total += $voiture['prix'];
                    ?>
                    <div class="profil">
                        <img class="image_voiture" src="<?= htmlspecialchars($voiture['image_url']) ?>" alt="<?= htmlspecialchars($voiture['modele']) ?>">
                        <dl class="centre">
                            <dt><u><b><h2><?= htmlspecialchars($voiture['modele']) ?></h2></b></u></dt>
                            <dd>
                                <ul>
                                    <li>Marque : <?= htmlspecialchars($voiture['marque']) ?></li>
                                    <li>Carburant : <?= htmlspecialchars($voiture['carburant']) ?></li>
                                    <li>Prix : <?= number_format($voiture['prix'], 0, ',', ' ') ?> €</li>
                                </ul>
                            </dd>
                        </dl>
                    </div>
                    <br><br><br><br>
                    <?php
                }
                $sql->close();
            }
            ?>
            <!-- ==================== -->
            <!-- RECAPITULATIF -->
            <!-- ==================== -->
            <div class="recapitulatif">
                <h2>Récapitulatif de la commande</h2>
                <p><strong>Total : <?= number_format($total, 2) ?> €</strong></p>
                <form action="traitement_paiement.php" method="post">
                    <button type="submit" class="bouton-paiement">Procéder au paiement</button>
                </form>
            </div>
            <?php
        } else {
            echo "<p>Votre panier est vide.</p>";
        }
        ?>
    </div>
</body>
</html>
<?php
$conn->close();
?>