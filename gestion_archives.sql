-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mer. 31 déc. 2025 à 09:03
-- Version du serveur : 8.2.0
-- Version de PHP : 8.2.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `gestion_archives`
--

-- --------------------------------------------------------

--
-- Structure de la table `archive`
--

DROP TABLE IF EXISTS `archive`;
CREATE TABLE IF NOT EXISTS `archive` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titre` varchar(200) NOT NULL,
  `auteur` varchar(150) NOT NULL,
  `service` varchar(150) NOT NULL,
  `date_archivage` date NOT NULL,
  `description` text NOT NULL,
  `fichier` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL,
  `reference` varchar(50) NOT NULL,
  `type_doc` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `archive`
--

INSERT INTO `archive` (`id`, `titre`, `auteur`, `service`, `date_archivage`, `description`, `fichier`, `created_at`, `reference`, `type_doc`) VALUES
(19, 'RAPPORT EN ARCHIVE', 'Mr Akou', 'archivage ', '2025-12-30', '', 'file_6953b1951ab73.pdf', '2025-12-30 11:03:49', 'ARCH-005', 'Contrat'),
(17, 'RAPPORT DE STAGE ', 'M.WILFRIED', 'Service Informatique', '2025-12-12', 'rapport enn informatique ', 'file_693bcc32ba86e.pdf', '2025-12-12 08:02:58', 'ARCH-02', 'Rapport'),
(18, 'RAPPORT DE STAGE ', 'M.WILFRIED', 'Service Informatique', '2025-12-29', '', 'file_6952529d94a98.pdf', '2025-12-29 10:06:21', 'ARCH-02', 'Rapport');

-- --------------------------------------------------------

--
-- Structure de la table `archiviste`
--

DROP TABLE IF EXISTS `archiviste`;
CREATE TABLE IF NOT EXISTS `archiviste` (
  `id_arch` int NOT NULL AUTO_INCREMENT,
  `nom_arch` int NOT NULL,
  `pre_arch` int NOT NULL,
  PRIMARY KEY (`id_arch`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `boite`
--

DROP TABLE IF EXISTS `boite`;
CREATE TABLE IF NOT EXISTS `boite` (
  `id_boit` int NOT NULL AUTO_INCREMENT,
  `nom_boit` varchar(150) NOT NULL,
  `id_rayon` int NOT NULL,
  PRIMARY KEY (`id_boit`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `bord_destruction`
--

DROP TABLE IF EXISTS `bord_destruction`;
CREATE TABLE IF NOT EXISTS `bord_destruction` (
  `id_bord_des` int NOT NULL AUTO_INCREMENT,
  `bord_des_dat` date NOT NULL,
  `bord_des_heure` time NOT NULL,
  PRIMARY KEY (`id_bord_des`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

DROP TABLE IF EXISTS `client`;
CREATE TABLE IF NOT EXISTS `client` (
  `id_clt` int NOT NULL AUTO_INCREMENT,
  `clt_nom` varchar(150) NOT NULL,
  `clt_cont` varchar(150) NOT NULL,
  PRIMARY KEY (`id_clt`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `documents`
--

DROP TABLE IF EXISTS `documents`;
CREATE TABLE IF NOT EXISTS `documents` (
  `id_doc` int NOT NULL AUTO_INCREMENT,
  `doc_tit` varchar(200) NOT NULL,
  `doc_typ` varchar(150) NOT NULL,
  `doc_etat` varchar(11) NOT NULL,
  `id_boit` int NOT NULL,
  `id_clt` int NOT NULL,
  `id_arch` int NOT NULL,
  PRIMARY KEY (`id_doc`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `rayon`
--

DROP TABLE IF EXISTS `rayon`;
CREATE TABLE IF NOT EXISTS `rayon` (
  `id_ray` int NOT NULL AUTO_INCREMENT,
  `ray_nom` varchar(150) NOT NULL,
  PRIMARY KEY (`id_ray`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `regle_de_conservation`
--

DROP TABLE IF EXISTS `regle_de_conservation`;
CREATE TABLE IF NOT EXISTS `regle_de_conservation` (
  `id_regl_cons` int NOT NULL AUTO_INCREMENT,
  `doc_etat` varchar(100) NOT NULL,
  PRIMARY KEY (`id_regl_cons`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `login` varchar(100) NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `login`, `password`, `email`, `created_at`) VALUES
(11, 'mr Akou', 'ea34644fe473e85411261b3335f5c2298ea8d1ea', 'Akou@gmail.com', '2025-12-30 11:01:20'),
(10, 'laflamme', '90c9d7bdfb9d0c5e66af97805a37e344db1ed038', 'laflamme@gmail.com', '2025-12-12 08:02:04');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
