<?php
# XIE Danvy et Franck Ni - Projet Site Vente Voitures
# Fichier : commentaires.php
# Description : Système de commentaires utilisateurs
# Dernière modification : [DATE]

// Connexion BDD existante (utilise la même que le reste du site)
$conn = new mysqli("localhost", "root", "", "siteWeb");

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['commentaire'])) {
    $commentaire = htmlspecialchars($_POST['commentaire']);
    $utilisateur_id = $_SESSION['utilisateur'] ?? null;
    
    if ($utilisateur_id && !empty($commentaire)) {
        $stmt = $conn->prepare("INSERT INTO commentaires (utilisateur_id, texte, date) VALUES (?, ?, NOW())");
        $stmt->bind_param("is", $utilisateur_id, $commentaire);
        $stmt->execute();
    }
}
?>
<!-- Ajoutez ce style en haut du fichier commentaire.php -->

<!-- Section à placer avant le </body> -->
<section class="commentaires">
    <h2>Vos avis</h2>
    
    <!-- Formulaire (réservé aux connectés) -->
    <?php if (isset($_SESSION['utilisateur'])): ?>
    <form method="POST">
        <textarea name="commentaire" placeholder="Votre commentaire..." required></textarea>
        <button type="submit">Envoyer</button>
    </form>
    <?php else: ?>
    <p><a href="connexion.php">Connectez-vous</a> pour laisser un commentaire.</p>
    <?php endif; ?>
    
    <!-- Affichage des commentaires -->
    <div class="liste-commentaires">
        <?php
        $result = $conn->query("
            SELECT c.texte, c.date, u.email 
            FROM commentaires c
            JOIN utilisateur u ON c.utilisateur_id = u.id
            ORDER BY c.date DESC
            LIMIT 10
        ");
        
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo '<div class="commentaire">';
                echo '<p><strong>' . htmlspecialchars($row['email']) . '</strong> - ' 
                     . date('d/m/Y', strtotime($row['date'])) . '</p>';
                echo '<p>' . nl2br(htmlspecialchars($row['texte'])) . '</p>';
                echo '</div>';
            }
        } else {
            echo '<p>Soyez le premier à commenter !</p>';
        }
        ?>
    </div>
</section>

<style>
.commentaires {
    margin: 2rem auto;
    max-width: 800px;
    padding: 1rem;
    border-top: 1px solid #ddd;
}
.commentaire {
    margin: 1rem 0;
    padding: 1rem;
    background: #f9f9f9;
    border-radius: 5px;
}
textarea {
    width: 100%;
    padding: 0.5rem;
    margin-bottom: 0.5rem;
}
</style>