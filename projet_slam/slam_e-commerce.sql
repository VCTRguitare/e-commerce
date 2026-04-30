-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : jeu. 30 avr. 2026 à 14:33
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
-- Base de données : `slam_e-commerce`
--

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) COLLATE utf8mb4_bin NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`id`, `nom`) VALUES
(1, 'foot'),
(2, 'tennis'),
(3, 'cyclisme'),
(4, 'boxe');

-- --------------------------------------------------------

--
-- Structure de la table `commandes`
--

DROP TABLE IF EXISTS `commandes`;
CREATE TABLE IF NOT EXISTS `commandes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `prix_total` float DEFAULT NULL,
  `statut` varchar(50) COLLATE utf8mb4_bin NOT NULL,
  `date_commande` date DEFAULT NULL,
  `id_client` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Déchargement des données de la table `commandes`
--

INSERT INTO `commandes` (`id`, `prix_total`, `statut`, `date_commande`, `id_client`) VALUES
(1, 90, 'validée', '2026-03-02', 1),
(2, 160, 'validée', '2026-03-05', 1),
(3, 80, 'validée', '2026-03-05', 1),
(4, 80, 'validée', '2026-03-05', 1),
(5, 460, 'en attente', NULL, 1),
(6, 410, 'validée', '2026-03-13', 2),
(7, 0, 'en attente', NULL, 2),
(8, 0, 'en attente', NULL, 3),
(10, 1050, 'validée', '2026-03-13', 5),
(11, 0, 'en attente', NULL, 5);

-- --------------------------------------------------------

--
-- Structure de la table `logs_activite`
--

DROP TABLE IF EXISTS `logs_activite`;
CREATE TABLE IF NOT EXISTS `logs_activite` (
  `id_log` int NOT NULL AUTO_INCREMENT,
  `date_visite` datetime DEFAULT CURRENT_TIMESTAMP,
  `url_page` varchar(255) COLLATE utf8mb4_bin NOT NULL,
  `adresse_ip` varchar(45) COLLATE utf8mb4_bin NOT NULL,
  `id_utilisateur` int DEFAULT NULL,
  PRIMARY KEY (`id_log`),
  KEY `id_utilisateur` (`id_utilisateur`)
) ENGINE=MyISAM AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Déchargement des données de la table `logs_activite`
--

INSERT INTO `logs_activite` (`id_log`, `date_visite`, `url_page`, `adresse_ip`, `id_utilisateur`) VALUES
(1, '2026-04-23 15:50:32', '/projet_slam/index.php', '::1', 1),
(2, '2026-04-23 15:50:41', '/projet_slam/index.php', '::1', NULL),
(3, '2026-04-23 15:50:42', '/projet_slam/profil.php', '::1', NULL),
(4, '2026-04-23 15:50:42', '/projet_slam/se_connecter.php', '::1', NULL),
(5, '2026-04-23 15:50:48', '/projet_slam/se_connecter.php', '::1', NULL),
(6, '2026-04-23 15:50:48', '/projet_slam/index.php', '::1', 1),
(7, '2026-04-23 15:50:50', '/projet_slam/index.php', '::1', 1),
(8, '2026-04-23 15:50:51', '/projet_slam/profil.php', '::1', 1),
(9, '2026-04-23 15:50:52', '/projet_slam/panier.php', '::1', 1),
(10, '2026-04-23 15:58:26', '/projet_slam/panier.php', '::1', 1),
(11, '2026-04-23 15:58:37', '/projet_slam/panier.php', '::1', 1),
(12, '2026-04-23 15:58:38', '/projet_slam/affichage_logs.php', '::1', 1),
(13, '2026-04-23 15:59:25', '/projet_slam/affichage_logs.php', '::1', 1),
(14, '2026-04-23 16:00:54', '/projet_slam/affichage_logs.php', '::1', 1),
(15, '2026-04-23 16:01:56', '/projet_slam/affichage_logs.php', '::1', 1),
(16, '2026-04-23 16:02:50', '/projet_slam/affichage_logs.php', '::1', 1),
(17, '2026-04-23 16:02:59', '/projet_slam/affichage_logs.php', '::1', 1),
(18, '2026-04-23 16:03:06', '/projet_slam/affichage_logs.php', '::1', 1),
(19, '2026-04-23 16:03:24', '/projet_slam/affichage_logs.php', '::1', 1),
(20, '2026-04-23 16:04:08', '/projet_slam/affichage_logs.php', '::1', 1),
(21, '2026-04-23 16:04:37', '/projet_slam/affichage_logs.php', '::1', 1),
(22, '2026-04-23 16:05:26', '/projet_slam/affichage_logs.php', '::1', 1),
(23, '2026-04-23 16:09:04', '/projet_slam/affichage_logs.php', '::1', 1),
(24, '2026-04-23 16:11:25', '/projet_slam/affichage_logs.php', '::1', 1),
(25, '2026-04-23 16:12:08', '/projet_slam/affichage_logs.php', '::1', 1),
(26, '2026-04-23 16:17:50', '/projet_slam/index.php', '::1', 1),
(27, '2026-04-23 16:33:56', '/projet_slam/index.php', '::1', 1),
(28, '2026-04-24 08:00:45', '/projet_slam/', '::1', 1),
(29, '2026-04-24 08:15:08', '/projet_slam/', '::1', 1),
(30, '2026-04-24 08:27:59', '/projet_slam/profil.php', '::1', 1),
(31, '2026-04-24 08:28:02', '/projet_slam/panier.php', '::1', 1),
(32, '2026-04-24 08:28:09', '/projet_slam/index.php', '::1', NULL),
(33, '2026-04-24 08:28:51', '/projet_slam/admin.php', '::1', NULL),
(34, '2026-04-24 08:28:51', '/projet_slam/index.php', '::1', NULL),
(35, '2026-04-24 08:29:02', '/projet_slam/se_connecter.php', '::1', NULL),
(36, '2026-04-24 08:29:06', '/projet_slam/se_connecter.php', '::1', NULL),
(37, '2026-04-24 08:29:06', '/projet_slam/index.php', '::1', 1),
(38, '2026-04-24 08:29:14', '/projet_slam/admin.php', '::1', 1),
(39, '2026-04-24 08:29:23', '/projet_slam/affichage_logs.php', '::1', 1);

-- --------------------------------------------------------

--
-- Structure de la table `produits`
--

DROP TABLE IF EXISTS `produits`;
CREATE TABLE IF NOT EXISTS `produits` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) COLLATE utf8mb4_bin NOT NULL,
  `image_url` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `prix` float NOT NULL,
  `description` text COLLATE utf8mb4_bin NOT NULL,
  `stock` int NOT NULL,
  `id_categorie` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_categorie` (`id_categorie`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Déchargement des données de la table `produits`
--

INSERT INTO `produits` (`id`, `nom`, `image_url`, `prix`, `description`, `stock`, `id_categorie`) VALUES
(1, 'ballon de foot', 'images/ballon_foot', 15, '...', 46, 1),
(2, 'maillot de foot', 'images/maillot_foot', 60, '...', 34, 1),
(3, 'raquette de tennis', 'images/raquette.jpg', 35, '...', 45, 2),
(4, 'short de tennis', 'images/short_tennis', 45, '...', 28, 2),
(5, 'vélo de route', 'images/velo', 350, '...', 3, 3),
(6, 'VTT', 'images/vtt', 350, '...', 7, 3),
(7, 'chaussures à crampons', 'images/crampons', 35, '...', 40, 1),
(8, 'protège-tibias', 'images/protege-tibias', 20, '...', 30, 1),
(9, 'casque', 'images/casque', 40, '...', 26, 3),
(10, 'gants de boxe', 'images/gants_boxe', 35, '...', 12, 4);

-- --------------------------------------------------------

--
-- Structure de la table `produits_commandes`
--

DROP TABLE IF EXISTS `produits_commandes`;
CREATE TABLE IF NOT EXISTS `produits_commandes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `prix` float NOT NULL,
  `quantite` int NOT NULL,
  `id_produit` int NOT NULL,
  `id_commande` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Déchargement des données de la table `produits_commandes`
--

INSERT INTO `produits_commandes` (`id`, `prix`, `quantite`, `id_produit`, `id_commande`) VALUES
(1, 30, 2, 1, 1),
(3, 60, 1, 2, 1),
(8, 80, 2, 9, 3),
(6, 160, 4, 3, 2),
(9, 80, 4, 8, 4),
(10, 180, 3, 2, 5),
(11, 40, 1, 9, 5),
(12, 240, 6, 3, 5),
(13, 60, 1, 2, 6),
(14, 350, 1, 6, 6),
(16, 1050, 3, 5, 10);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

DROP TABLE IF EXISTS `utilisateurs`;
CREATE TABLE IF NOT EXISTS `utilisateurs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_bin NOT NULL,
  `mdp` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `date_creation` date NOT NULL,
  `role` varchar(50) COLLATE utf8mb4_bin DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `nom`, `email`, `mdp`, `date_creation`, `role`) VALUES
(1, 'VCTR', 'dutelvictor@gmail.com', '$2y$10$M6H4qXmjkV5nV/AHk8yLQe.vkMnnkyYWtVE3qPGlNOcYJmtMqBJGe', '2026-03-02', 'admin'),
(2, 'DUTEL', 'victor.dutel@mediaschool.me', '$2y$10$WnCn2tnqqdbMRs8stc0dm.jb8G8B3M/QMWR32WLRIY.yld27VvnHa', '2026-03-02', 'client'),
(3, 'Kylian', 'kylian.poupart@mediaschool.me', '$2y$10$mvlJt5G751iAhFdkb7ejL.jBdCzjj18TzjZOIhjEOzmsMUSOFF5H.', '2026-03-13', 'client'),
(5, NULL, 'jeff@mail.fr', '$2y$10$Of.zmmI.UN9FIrMrI2F0LOxJKYPiEEurKEEB6iQPDmK7QBCoBZ2TC', '2026-03-13', 'client');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
