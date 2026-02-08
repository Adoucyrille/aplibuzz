-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : Dim 08 fév. 2026 à 15:20
-- Version du serveur :  5.7.31
-- Version de PHP : 7.3.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `buzzdatabase`
--

-- --------------------------------------------------------

--
-- Structure de la table `buzz`
--

DROP TABLE IF EXISTS `buzz`;
CREATE TABLE IF NOT EXISTS `buzz` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titre` varchar(150) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` varchar(250) DEFAULT NULL,
  `lien` varchar(255) DEFAULT NULL,
  `date_pub` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `buzz`
--

INSERT INTO `buzz` (`id`, `titre`, `image`, `description`, `lien`, `date_pub`) VALUES
(4, 'les plages de la côte d\'ivoire', '1770561579_plage2.jpg', 'un atout essentiel pour attirer d\'autres peuples à venir découvrir notre beau pays', 'https://www.pulse.ci/article/10-belles-plages-de-cote-divoire-a-visiter-absolument-en-2025-2025112117560346333', '2026-02-08 14:39:39'),
(3, 'le touriste ivoirien', '1770561333_elepha.jpg', 'un pilier de l\'économie ivoirienne pour notre hospitalité', 'https://www.bing.com/search?q=tourisme+ivoirien&amp;FORM=AWRE', '2026-02-08 14:35:33'),
(5, 'Himra', '1770563580_lookat-himra-bt.webp', 'L\'un des meilleurs artistes ivoiriens du moment avec son hit de soutien aux éléphant pendant la CAN', 'https://www.youtube.com/@himraofficiel3231/videos', '2026-02-08 15:13:00');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
