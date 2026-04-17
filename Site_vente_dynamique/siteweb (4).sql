-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : lun. 28 avr. 2025 à 21:19
-- Version du serveur : 9.1.0
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `siteweb`
--

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

DROP TABLE IF EXISTS `client`;
CREATE TABLE IF NOT EXISTS `client` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `prénom` varchar(100) NOT NULL,
  `adresse` varchar(100) NOT NULL,
  `mail` varchar(100) NOT NULL,
  `téléphone` varchar(20) NOT NULL,
  `carteBancaire` int NOT NULL,
  `plaqueImmatriculation` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `plaqueImmatriculation` (`plaqueImmatriculation`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `client`
--

INSERT INTO `client` (`id`, `nom`, `prénom`, `adresse`, `mail`, `téléphone`, `carteBancaire`, `plaqueImmatriculation`) VALUES
(1, 'geg', 'de', '87 eveu de france', 'lucfre@gmail.com', '91928', 12345, 'IJ-678-KL'),
(2, 'geg', 'de', '87 eveu de france', 'lucfre@gmail.com', '91928', 12345, 'YZ-890-AB'),
(3, 'geg', 'de', '87 eveu de france', 'lucfre@gmail.com', '91928', 12345, 'AB-123-CD'),
(4, 'geg', 'de', '87 eveu de france', 'lucfre@gmail.com', '91928', 12345, 'AB-123-CD'),
(5, 'geg', 'de', '87 eveu de france', 'lucfre@gmail.com', '91928', 12345, 'UV-567-WX'),
(6, 'Huang', 'Yanis', '34 rue de fm', 'hanugyanis@gmail.com', '01929810', 1727, 'MN-901-OP'),
(7, 'Ni', 'Franck', '65 avenue des singes', 'sonikbled@gmail.com', '0652170320', 52222222, 'AB-123-CD'),
(8, 'Ni', 'Fk', '55rue rue', 'sonikbled@gmail.com', '0652170320', 52222222, 'AB-123-CD');

-- --------------------------------------------------------

--
-- Structure de la table `commandes`
--

DROP TABLE IF EXISTS `commandes`;
CREATE TABLE IF NOT EXISTS `commandes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `utilisateur_id` int DEFAULT NULL,
  `produits` text,
  `total` decimal(10,2) DEFAULT NULL,
  `date_commande` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `utilisateur_id` (`utilisateur_id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `commandes`
--

INSERT INTO `commandes` (`id`, `utilisateur_id`, `produits`, `total`, `date_commande`) VALUES
(1, 5, 'YZ-901-AB,WX-789-YZ,EF-456-GH', 110000.00, '2025-04-28 19:57:11'),
(2, 5, 'YZ-901-AB,WX-789-YZ,EF-456-GH', 110000.00, '2025-04-28 19:57:17'),
(3, 5, 'YZ-901-AB,WX-789-YZ,EF-456-GH', 110000.00, '2025-04-28 20:00:52'),
(4, 5, 'YZ-901-AB,WX-789-YZ,EF-456-GH', 110000.00, '2025-04-28 20:03:02'),
(5, 7, 'AB-123-CD,YZ-901-AB', 55000.00, '2025-04-28 20:53:28'),
(6, 7, 'AB-123-CD', 25000.00, '2025-04-28 20:54:28');

-- --------------------------------------------------------

--
-- Structure de la table `commentaires`
--

DROP TABLE IF EXISTS `commentaires`;
CREATE TABLE IF NOT EXISTS `commentaires` (
  `id` int NOT NULL AUTO_INCREMENT,
  `utilisateur_id` int DEFAULT NULL,
  `texte` text,
  `date` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `utilisateur_id` (`utilisateur_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `commentaires`
--

INSERT INTO `commentaires` (`id`, `utilisateur_id`, `texte`, `date`) VALUES
(1, 7, 'salut\r\n', '2025-04-28 23:19:31');

-- --------------------------------------------------------

--
-- Structure de la table `occasion`
--

DROP TABLE IF EXISTS `occasion`;
CREATE TABLE IF NOT EXISTS `occasion` (
  `plaqueImmatriculation` varchar(20) NOT NULL,
  `marque` varchar(100) NOT NULL,
  `modèle` varchar(100) NOT NULL,
  `carburant` varchar(100) NOT NULL,
  `dateCirculation` varchar(20) NOT NULL,
  `kilometrage` int NOT NULL,
  `prix` int NOT NULL,
  `image_url` varchar(255) NOT NULL,
  PRIMARY KEY (`plaqueImmatriculation`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `occasion`
--

INSERT INTO `occasion` (`plaqueImmatriculation`, `marque`, `modèle`, `carburant`, `dateCirculation`, `kilometrage`, `prix`, `image_url`) VALUES
('ZZ-123-LR', 'Xiaomi', 'SU7', 'Electrique', '2025-04-12', 2, 100, 'https://upload.wikimedia.org/wikipedia/commons/thumb/7/74/Xiaomi_SU7_Max_001.jpg/960px-Xiaomi_SU7_Max_001.jpg'),
('KJ-678-HH', 'Xpeng', 'G9', 'Electrique', '2025-03-09', 2, 50000, 'https://upload.wikimedia.org/wikipedia/commons/thumb/d/d1/XPeng_G9_front_left_quarter_view.jpg/560px-XPeng_G9_front_left_quarter_view.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `réservation`
--

DROP TABLE IF EXISTS `réservation`;
CREATE TABLE IF NOT EXISTS `réservation` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `prénom` varchar(100) NOT NULL,
  `adresse` varchar(100) NOT NULL,
  `mail` varchar(100) NOT NULL,
  `téléphone` int NOT NULL,
  `date` varchar(20) NOT NULL,
  `concessionnaire` varchar(100) NOT NULL,
  `plaqueImmatriculation` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `plaqueImmatriculation` (`plaqueImmatriculation`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `réservation`
--

INSERT INTO `réservation` (`id`, `nom`, `prénom`, `adresse`, `mail`, `téléphone`, `date`, `concessionnaire`, `plaqueImmatriculation`) VALUES
(1, 'geg', 'de', '87 eveu de france', 'lucfre@gmail.com', 91928, '2025-03-28', 'Paris', 'IJ-678-KL'),
(2, 'geg', 'de', '87 eveu de france', 'lucfre@gmail.com', 91928, '2025-11-12', 'Paris', 'AB-123-CD'),
(3, 'Dada', 'Xixi', '66 mimi matard rue', 'cesrtmoi@gmail.com', 0, '2025-04-06', 'Marseille', 'KJ-678-HH'),
(4, 'Ni', 'Franck', '22 avenue des gorilles', 'sonikbled@gmail.com', 652170320, '2026-02-05', 'Mercedes', 'AB-123-CD');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

DROP TABLE IF EXISTS `utilisateur`;
CREATE TABLE IF NOT EXISTS `utilisateur` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(100) NOT NULL,
  `motdepasse` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id`, `email`, `motdepasse`) VALUES
(1, 'test@test.com', '1234'),
(2, 'obo@obo.com', '963'),
(3, 'sonikbled@gmail.com', '$2y$10$ncfQQm7C0xXzPearyqNTUORywFXarALzPgRynbOwT4jtaCNwU8zjO'),
(4, 'oo@gmail.com', '$2y$10$4h/v2I/PWdofkRfHwT5csOO5Y93TIkC2s/sEWMyJAdusmYnkXXdG6'),
(5, 'Danvy@gmail.com', '$2y$10$/xtP68UDpEcGFpv3y0As0u0OgIju5nWShlw9LLvpzPeDpLJWIJTk2'),
(6, 'testtest@gmail.com', '$2y$10$1.7tVUlj.MWgT09/6lNd0eX4ngQwZXLKG53vyn/3CPW77YfIBrXUm'),
(7, 'chien@gmail.com', '$2y$10$yTirrU1DimJChXX3ztkRx.xoYhaImgE6NcNvaFQs/8jRtT.7920DC');

-- --------------------------------------------------------

--
-- Structure de la table `voiture`
--

DROP TABLE IF EXISTS `voiture`;
CREATE TABLE IF NOT EXISTS `voiture` (
  `plaqueImmatriculation` varchar(20) NOT NULL,
  `marque` varchar(100) NOT NULL,
  `modele` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `carburant` varchar(100) NOT NULL,
  `prix` int NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `quantite` int DEFAULT '1',
  PRIMARY KEY (`plaqueImmatriculation`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `voiture`
--

INSERT INTO `voiture` (`plaqueImmatriculation`, `marque`, `modele`, `carburant`, `prix`, `image_url`, `quantite`) VALUES
('AB-123-CD', 'Mercedes', 'Class A', 'Diesel', 25000, 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/c5/Paris_Motor_Show_2018%2C_Paris_%281Y7A2049%29_%28cropped%29.jpg/560px-Paris_Motor_Show_2018%2C_Paris_%281Y7A2049%29_%28cropped%29.jpg', -1),
('YZ-901-AB', 'Mercedes', 'Class C', 'Diesel', 30000, 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e1/MB_W206_1.jpg/560px-MB_W206_1.jpg', -1),
('WX-789-YZ', 'Mercedes', 'GLE', 'Diesel', 60000, 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e9/Mercedes_GLE_Coupe_%2820811758863%29.jpg/560px-Mercedes_GLE_Coupe_%2820811758863%29.jpg', 0),
('UV-567-WX', 'Mercedes', 'Classe E', 'Diesel', 48000, 'https://upload.wikimedia.org/wikipedia/commons/thumb/0/08/Mercedes-Benz_W214_1X7A0885.jpg/560px-Mercedes-Benz_W214_1X7A0885.jpg', 1),
('EF-456-GH', 'Toyota', 'Corolla', 'Essence', 20000, 'https://upload.wikimedia.org/wikipedia/commons/thumb/f/f6/Toyota_Corolla_Limousine_Hybrid_Genf_2019_1Y7A5576.jpg/560px-Toyota_Corolla_Limousine_Hybrid_Genf_2019_1Y7A5576.jpg', 0),
('CD-234-EF', 'Toyota', 'Yaris', 'Hybride', 18000, 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/a8/Toyota_GR_Yaris_%28XP21%29_%E2%80%93_f_03052021.jpg/560px-Toyota_GR_Yaris_%28XP21%29_%E2%80%93_f_03052021.jpg', 1),
('AB-012-CD', 'Toyota', 'RAV4', 'Hybride', 28000, 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/a8/2019_Toyota_RAV4_Hybrid_01.jpg/560px-2019_Toyota_RAV4_Hybrid_01.jpg', 1),
('YZ-890-AB', 'Toyota', 'Prius', 'Hybride', 22000, 'https://upload.wikimedia.org/wikipedia/commons/thumb/b/b7/Toyota_Prius_2.0_HEV_Limited_%28V%29_%E2%80%93_f_18112022.jpg/560px-Toyota_Prius_2.0_HEV_Limited_%28V%29_%E2%80%93_f_18112022.jpg', 1),
('KL-890-MN', 'Tesla', 'Model S', 'Electrique', 80000, 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/82/Tesla_Model_S_%28Facelift_ab_04-2016%29_trimmed.jpg/560px-Tesla_Model_S_%28Facelift_ab_04-2016%29_trimmed.jpg', 1),
('MN-012-OP', 'Tesla', 'Model 3', 'Electrique', 45000, 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/ab/Tesla_Model_3_%282023%29_Autofr%C3%BChling_Ulm_IMG_9282.jpg/560px-Tesla_Model_3_%282023%29_Autofr%C3%BChling_Ulm_IMG_9282.jpg', 1),
('IJ-678-KL', 'Tesla', 'Model Y', 'Electrique', 50000, 'https://upload.wikimedia.org/wikipedia/commons/thumb/5/5c/Tesla_Model_Y_1X7A6211.jpg/560px-Tesla_Model_Y_1X7A6211.jpg', 1),
('IJ-789-KL', 'BMW', 'Serie 3', 'Diesel', 35000, 'https://upload.wikimedia.org/wikipedia/commons/thumb/0/03/2019_BMW_320d_xDrive_M_Sport_2.0_Front.jpg/560px-2019_BMW_320d_xDrive_M_Sport_2.0_Front.jpg', 1),
('GH-567-IJ', 'BMW', 'X5', 'Diesel', 55000, 'https://upload.wikimedia.org/wikipedia/commons/thumb/f/f1/2019_BMW_X5_M50d_Automatic_3.0.jpg/560px-2019_BMW_X5_M50d_Automatic_3.0.jpg', 1),
('EF-345-GH', 'BMW', 'i3', 'Electrique', 32000, 'https://upload.wikimedia.org/wikipedia/commons/thumb/9/98/2018_BMW_i3_facelift_%281%29.jpg/560px-2018_BMW_i3_facelift_%281%29.jpg', 1),
('UV-678-WX', 'Renault', 'Clio', 'Essence', 12000, 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/a3/2023_Renault_Clio_RS_Line_E-Tech_Hybrid.jpg/560px-2023_Renault_Clio_RS_Line_E-Tech_Hybrid.jpg', 1),
('ST-456-UV', 'Renault', 'Megane', 'Diesel', 15000, 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/a9/Renault_M%C3%A9gane_III_Phase_I_GT.JPG/560px-Renault_M%C3%A9gane_III_Phase_I_GT.JPG', 1),
('QR-234-ST', 'Renault', 'Captur', 'Essence', 17000, 'https://upload.wikimedia.org/wikipedia/commons/thumb/7/77/2020_Renault_Captur_S_Edition_Front_%281%29.jpg/639px-2020_Renault_Captur_S_Edition_Front_%281%29.jpg', 1),
('QR-345-ST', 'Range Rover', 'Evoque', 'Essence', 40000, 'https://upload.wikimedia.org/wikipedia/commons/thumb/f/ff/Land_Rover_Range_Rover_Evoque_L538_4_China_2014-04-25.jpg/560px-Land_Rover_Range_Rover_Evoque_L538_4_China_2014-04-25.jpg', 1),
('OP-123-QR', 'Range Rover', 'Sport', 'Essence', 70000, 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/c6/2023_Range_Rover_Sport_2.jpg/560px-2023_Range_Rover_Sport_2.jpg', 1),
('MN-901-OP', 'Range Rover', 'Velar', 'Essence', 65000, 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/88/Range_Rover_Velar.jpg/560px-Range_Rover_Velar.jpg', 1);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
