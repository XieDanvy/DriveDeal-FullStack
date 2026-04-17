# Plateforme de Vente de Véhicules (PHP/SQL)

DriveDeal est un site web dynamique de concession automobile permettant la gestion de véhicules neufs et d'occasion. Le projet repose sur une architecture **LAMP** (Linux, Apache, MySQL, PHP) et propose une expérience complète, de la consultation du catalogue à la gestion d'un panier d'achat.

## Fonctionnalités Clés

* **Catalogue Dynamique :** Affichage automatique des véhicules classés par marques grâce à des requêtes SQL optimisées.
* **Espace Client Complet :** Système d'inscription et de connexion sécurisé avec gestion des sessions utilisateur (`session_start`).
* **Gestion de Panier :** Possibilité d'ajouter des véhicules au panier et de gérer ses intentions d'achat.
* **Marché de l'Occasion (C2C) :** Section dédiée permettant aux utilisateurs de poster leurs propres annonces de véhicules et d'interagir avec d'autres vendeurs.
* **Réservations :** Module de réservation d'essais routiers directement via la plateforme.

## Stack Technique

* **Backend :** PHP 8.x (Logique métier, gestion des sessions, sécurité).
* **Base de données :** MySQL (Modélisation relationnelle pour l'inventaire et les utilisateurs).
* **Frontend :** HTML5, CSS3 , JavaScript.
* **Serveur :** Compatible Apache / XAMPP / WAMP.

## Structure du Projet (Extraits)

* `SiteVenteVoiture_XieDanvy_YanisHuang.php` : Page d'accueil orchestrant l'affichage dynamique des véhicules.
* `connexion.php` / `inscription.php` : Gestion de l'authentification.
* `sectionOccasion.php` : Module de vente entre particuliers.
* `panier.php` / `ajouter_panier.php` : Logique de commande.
* `essai.php` : Système de réservation d'essais.

## Concepts Mis en Œuvre

* **Requêtes SQL complexes :** Récupération de données distinctes et jointures pour l'affichage par marques.
* **Sécurisation des données :** Utilisation de `htmlspecialchars()` pour prévenir les failles XSS.
* **Interactivité :** Navigation fluide via ancres nommées générées dynamiquement.

## Auteurs
Projet réalisé par **Xie Danvy** et **Yanis Huang**.