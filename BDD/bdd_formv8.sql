-- phpMyAdmin SQL Dump
-- version 6.0.0-dev+20261020.2c66fc86b6
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 17, 2026 at 01:43 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bdd_form`
--

-- --------------------------------------------------------

--
-- Table structure for table `choisit`
--
CREATE TABLE `choisit` (
  `id` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `id_1` varchar(50) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `choisit`
--

INSERT INTO `choisit` (`id`, `id_1`) VALUES
('0cef58390d2dadc6179f79c7d54750dc', '1976a8b915c7bc1011df2165f4b9e08d'),
('a62628f20102f87d4cac6669b61d2aea', 'bf49b971b363c26e70669fa59d941b38');

-- --------------------------------------------------------

--
-- Table structure for table `option_reponse`
--
CREATE TABLE `option_reponse` (
  `id` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `libelle` text COLLATE utf8mb4_general_ci,
  `est_correcte` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `option_reponse`
--

INSERT INTO `option_reponse` (`id`, `libelle`, `est_correcte`) VALUES
('000e06aa3a1c7706b42d9e75f44c1f9c', '64 milliards de dollars', '1'),
('127ec165d9506cd90c5101a78314c92a', 'Un cyber-range', '0'),
('1729219fcf792022a8e13fbdfbea0417', 'Oui, toujours', '0'),
('1976a8b915c7bc1011df2165f4b9e08d', 'stylo', '1'),
('1d6e12fa5d84b20e88bf7ecceff89bf4', 'Une formule de politesse', '0'),
('28974fda86de17d445ad8833a3504409', '1993', '0'),
('28e53e62dfc4ea740ae8bd9d64544aad', 'Non, c\'est prouvé impossible', '1'),
('290cbe748ad6c7b3d6dab44e4f7f81d7', 'vert', '1'),
('39c11304f2da723909f22a06ebf25432', 'un score bien connu du basket', '1'),
('3a4437ec329caaac455e6ec2a5449c2a', '1992', '0'),
('3be5bb1720ef15fb43b142d02fe37e71', 'Steve Balmer', '0'),
('3e737c02adabeee29a1caf9270f574ee', 'oui', '1'),
('4e7f620512241e2ed56e52c2731385e6', 'Une phase de production intense', '1'),
('5e924454af2411705b040b8b5b0f5cf6', 'Ammam', '1'),
('60af8af5b54de0e37325277af5bdfef9', 'bleu', '0'),
('64daaff29d14bbdc59e927b14945bbea', 'Permet d\'enlever l\'espaces entre 2 table', '0'),
('6677bbe4d72e458768f77fbc120abec8', 'Bakou', '0'),
('688496502f7906646fb301fdb0a3d5b3', 'un graphique chiffré', '0'),
('6aa1d1afe0ac2248f5223b858f783e73', 'Un plat libanais', '1'),
('70e2709360baa8d4f28aebead314a9d7', 'Un fleuve libanais', '0'),
('7ed6e7d4494d2e675bbaf647aca03ee7', 'Oui, avec assez de mémoire', '0'),
('8a624e33e34b7b7261451e011f6b4535', 'un message chiffré', '1'),
('8ae3928644acc0fa935ca7198db300e2', 'crayon', '0'),
('8dab9ae6d5f9ed0e9787943c7495e874', 'légume', '0'),
('906ae1947664309fe32134a2a8ac2351', 'un TRE', '0'),
('92783617347fe82f9f50301626ee6b1a', '64 milliards de Won', '0'),
('99e1d7d5e1a16d59719126bc089f2ce9', 'Permet d\'avoir une super coupe', '0'),
('9c7423d8e1a9b75fdc58d099bd968e4e', 'rouge', '0'),
('a020344f44a461752c68eb873a30a83d', 'Julien Poirier', '0'),
('a2e54fca61a6ea46112581fdfc226a5e', 'un algorithme de chiffrement', '0'),
('aacf779c84413062f193589ee95b195c', 'Une ville libanaise', '0'),
('abbc9da083479576e2ed7ccb879f931d', 'Bill  Gates', '1'),
('acffdd60321a05832ffa88c37875d941', 'un exercice physique', '1'),
('b55c925bdf30d01504726c678acbb1fe', 'non', '0'),
('b6ed152d8f1393917257dab99f42a20e', 'Permet d\'enlèver l\'espaces des 2 côtés d\'un string', '1'),
('ba58d5e0e2f7d0598e4596955dcfa96d', '64 milliards d\'euros', '0'),
('bf49b971b363c26e70669fa59d941b38', 'fruit', '1'),
('c3bea118e2b516a89dc74ad25819ff1a', 'le match France-Angleterre (rugby)', '1'),
('d26dbc6a80726dd93bd88b4d85a6bd27', 'Permet de trimer', '0'),
('d2dda6e42c94de7abd68e54965b883b8', 'On ne sait pas encore', '0'),
('d809b1e0ba8039b4ae80627f80fd8f70', '64 milliards de livres', '0'),
('da1cd709cf21ebcd63414777184b74a1', 'Erevan', '0'),
('de1b9b68c2300f55fc1ad1796d5f2f31', 'rouge', '0'),
('e263332ac87cfba9aecca9093aafafc7', 'Des céréales', '1'),
('e4be0fab1d6e103e7a389b859e8f621e', 'Talinn', '0'),
('e83d7ca6e5c9915a486f7ab6d78cfb7f', 'vert', '1'),
('ea8fa4c8560a21ad860105c1832240dd', '1991', '0'),
('ef412548d44df54be24a64ef0ebf82c0', 'bleu', '0'),
('f7018e9c084747cda8607b50978708c4', '1994', '1'),
('f86d29be108130a232f9fb7a2ff80517', 'une roue de chiffrement', '0'),
('f9fb9b12d0f1ebb5175080bbc9c0aa50', 'Une religion', '0'),
('ff624ca0cfdb692c6a6daabba2ed6961', 'Satnya Nadella', '0');

-- --------------------------------------------------------

--
-- Table structure for table `participation`
--
CREATE TABLE `participation` (
  `id` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `date_` date NOT NULL,
  `note` int NOT NULL,
  `id_1` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `id_2` varchar(60) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `participation`
--

INSERT INTO `participation` (`id`, `date_`, `note`, `id_1`, `id_2`) VALUES
('750ebec6e5f68f7b2eb498bb75a75266', '2026-12-16', 20, 'df6aa014e3bf1ed117198169419f025f', 'usr_6b2278fcb1b402.83168712'),
('cdf30388016d23d0cb543460404ddbc8', '2026-12-17', 20, '3b764f253a0e5c665038d53557b7f900', 'usr_6b2278fcb1b402.83168712');

-- --------------------------------------------------------

--
-- Table structure for table `propose`
--
CREATE TABLE `propose` (
  `id` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `id_1` varchar(50) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `propose`
--

INSERT INTO `propose` (`id`, `id_1`) VALUES
('555c8fbc9a39e3bffabe0713d995e9b2', '000e06aa3a1c7706b42d9e75f44c1f9c'),
('bb7f1b9ce50bea7d7e489a645153c296', '127ec165d9506cd90c5101a78314c92a'),
('39192b1f677b3b2a54c7f6125045479c', '1729219fcf792022a8e13fbdfbea0417'),
('bda0175e3531e97951e3617874c0062d', '1976a8b915c7bc1011df2165f4b9e08d'),
('bb7f1b9ce50bea7d7e489a645153c296', '1d6e12fa5d84b20e88bf7ecceff89bf4'),
('6032865051426123a7c5b4338fd876f7', '28974fda86de17d445ad8833a3504409'),
('39192b1f677b3b2a54c7f6125045479c', '28e53e62dfc4ea740ae8bd9d64544aad'),
('422e577c4f236fbde9245f6379250d83', '290cbe748ad6c7b3d6dab44e4f7f81d7'),
('bb7f1b9ce50bea7d7e489a645153c296', '39c11304f2da723909f22a06ebf25432'),
('6032865051426123a7c5b4338fd876f7', '3a4437ec329caaac455e6ec2a5449c2a'),
('63555da23c34cebb9f3749fe4f044814', '3be5bb1720ef15fb43b142d02fe37e71'),
('bba480baacb6b0306f747d73721739b7', '3e737c02adabeee29a1caf9270f574ee'),
('808179f5027c9106bfb2a17df396d0b6', '4e7f620512241e2ed56e52c2731385e6'),
('2b33be44fe88a4f0b1af8fdf382c9790', '5e924454af2411705b040b8b5b0f5cf6'),
('5f371f2851af227ef203bf08a5e2e5d3', '60af8af5b54de0e37325277af5bdfef9'),
('a5180bdc72a02b8009e3cb849e28a78f', '64daaff29d14bbdc59e927b14945bbea'),
('2b33be44fe88a4f0b1af8fdf382c9790', '6677bbe4d72e458768f77fbc120abec8'),
('d90dd1e072ce0176dc468ba8a71ed9a4', '688496502f7906646fb301fdb0a3d5b3'),
('4bcbea87aa75db89ba5aa285e7506b50', '6aa1d1afe0ac2248f5223b858f783e73'),
('4bcbea87aa75db89ba5aa285e7506b50', '70e2709360baa8d4f28aebead314a9d7'),
('39192b1f677b3b2a54c7f6125045479c', '7ed6e7d4494d2e675bbaf647aca03ee7'),
('d90dd1e072ce0176dc468ba8a71ed9a4', '8a624e33e34b7b7261451e011f6b4535'),
('bda0175e3531e97951e3617874c0062d', '8ae3928644acc0fa935ca7198db300e2'),
('b7e51b3bfbe595db5157afd5c38e600d', '8dab9ae6d5f9ed0e9787943c7495e874'),
('bb7f1b9ce50bea7d7e489a645153c296', '906ae1947664309fe32134a2a8ac2351'),
('555c8fbc9a39e3bffabe0713d995e9b2', '92783617347fe82f9f50301626ee6b1a'),
('a5180bdc72a02b8009e3cb849e28a78f', '99e1d7d5e1a16d59719126bc089f2ce9'),
('5f371f2851af227ef203bf08a5e2e5d3', '9c7423d8e1a9b75fdc58d099bd968e4e'),
('63555da23c34cebb9f3749fe4f044814', 'a020344f44a461752c68eb873a30a83d'),
('d90dd1e072ce0176dc468ba8a71ed9a4', 'a2e54fca61a6ea46112581fdfc226a5e'),
('4bcbea87aa75db89ba5aa285e7506b50', 'aacf779c84413062f193589ee95b195c'),
('63555da23c34cebb9f3749fe4f044814', 'abbc9da083479576e2ed7ccb879f931d'),
('808179f5027c9106bfb2a17df396d0b6', 'acffdd60321a05832ffa88c37875d941'),
('bba480baacb6b0306f747d73721739b7', 'b55c925bdf30d01504726c678acbb1fe'),
('a5180bdc72a02b8009e3cb849e28a78f', 'b6ed152d8f1393917257dab99f42a20e'),
('555c8fbc9a39e3bffabe0713d995e9b2', 'ba58d5e0e2f7d0598e4596955dcfa96d'),
('b7e51b3bfbe595db5157afd5c38e600d', 'bf49b971b363c26e70669fa59d941b38'),
('808179f5027c9106bfb2a17df396d0b6', 'c3bea118e2b516a89dc74ad25819ff1a'),
('a5180bdc72a02b8009e3cb849e28a78f', 'd26dbc6a80726dd93bd88b4d85a6bd27'),
('39192b1f677b3b2a54c7f6125045479c', 'd2dda6e42c94de7abd68e54965b883b8'),
('555c8fbc9a39e3bffabe0713d995e9b2', 'd809b1e0ba8039b4ae80627f80fd8f70'),
('2b33be44fe88a4f0b1af8fdf382c9790', 'da1cd709cf21ebcd63414777184b74a1'),
('422e577c4f236fbde9245f6379250d83', 'de1b9b68c2300f55fc1ad1796d5f2f31'),
('808179f5027c9106bfb2a17df396d0b6', 'e263332ac87cfba9aecca9093aafafc7'),
('2b33be44fe88a4f0b1af8fdf382c9790', 'e4be0fab1d6e103e7a389b859e8f621e'),
('5f371f2851af227ef203bf08a5e2e5d3', 'e83d7ca6e5c9915a486f7ab6d78cfb7f'),
('6032865051426123a7c5b4338fd876f7', 'ea8fa4c8560a21ad860105c1832240dd'),
('422e577c4f236fbde9245f6379250d83', 'ef412548d44df54be24a64ef0ebf82c0'),
('6032865051426123a7c5b4338fd876f7', 'f7018e9c084747cda8607b50978708c4'),
('d90dd1e072ce0176dc468ba8a71ed9a4', 'f86d29be108130a232f9fb7a2ff80517'),
('4bcbea87aa75db89ba5aa285e7506b50', 'f9fb9b12d0f1ebb5175080bbc9c0aa50'),
('63555da23c34cebb9f3749fe4f044814', 'ff624ca0cfdb692c6a6daabba2ed6961');

-- --------------------------------------------------------

--
-- Table structure for table `question`
--
CREATE TABLE `question` (
  `id` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `enonce` text COLLATE utf8mb4_general_ci,
  `type` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `points` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ordre` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `id_1` varchar(50) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `question`
--

INSERT INTO `question` (`id`, `enonce`, `type`, `points`, `ordre`, `id_1`) VALUES
('2b33be44fe88a4f0b1af8fdf382c9790', 'c\'est quoi la capitale de Jordanie ?', 'choix_unique', '2', '6', '6b742e868420ebccf6b3267fc912018c'),
('39192b1f677b3b2a54c7f6125045479c', 'Peut-on prédire l\'arrêt de tout programme ?', 'choix_unique', '2', '9', '6b742e868420ebccf6b3267fc912018c'),
('422e577c4f236fbde9245f6379250d83', 'clacoa', 'choix_unique', '1', '1', 'e157de84f7235ac66404b2f7e7dd8fb6'),
('4bcbea87aa75db89ba5aa285e7506b50', 'Qu\'est-ce que le mjaddarah ?', 'choix_unique', '2', '4', '6b742e868420ebccf6b3267fc912018c'),
('555c8fbc9a39e3bffabe0713d995e9b2', 'A combien s\'élève le PIB de la Jordanie ?', 'choix_unique', '2', '2', '6b742e868420ebccf6b3267fc912018c'),
('5f371f2851af227ef203bf08a5e2e5d3', 'clacoa', 'choix_unique', '1', '1', '20e91e2fd46b2a002c3ec853844de641'),
('6032865051426123a7c5b4338fd876f7', 'En quelle année a été créer le language PHP ?', 'choix_unique', '2', '3', '6b742e868420ebccf6b3267fc912018c'),
('63555da23c34cebb9f3749fe4f044814', 'Qui à créer Microsoft ?', 'choix_unique', '2', '5', '6b742e868420ebccf6b3267fc912018c'),
('808179f5027c9106bfb2a17df396d0b6', 'Qu\'est ce que le crunch ?', 'choix_multiple', '2', '10', '6b742e868420ebccf6b3267fc912018c'),
('a5180bdc72a02b8009e3cb849e28a78f', 'A quoi sert trim() ?', 'choix_unique', '1', '1', '6b742e868420ebccf6b3267fc912018c'),
('b7e51b3bfbe595db5157afd5c38e600d', 'pomélo ?', 'choix_unique', '1', '1', 'df6aa014e3bf1ed117198169419f025f'),
('bb7f1b9ce50bea7d7e489a645153c296', 'Qu\'est ce que 6-7 ?', 'choix_unique', '2', '7', '6b742e868420ebccf6b3267fc912018c'),
('bba480baacb6b0306f747d73721739b7', 'Est ce que le pomélo est un fruit ?', 'choix_unique', '1', '1', '5165d90987fee0487f571922a05ef80f'),
('bda0175e3531e97951e3617874c0062d', 'crayon ou stylo ?', 'choix_unique', '1', '1', '3b764f253a0e5c665038d53557b7f900'),
('d90dd1e072ce0176dc468ba8a71ed9a4', 'Que signifie le terme cryptogramme ?', 'choix_unique', '2', '8', '6b742e868420ebccf6b3267fc912018c');

-- --------------------------------------------------------

--
-- Table structure for table `questionnaire`
--
CREATE TABLE `questionnaire` (
  `id` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `titre` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `statut` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `actif` varbinary(50) DEFAULT NULL,
  `jeton_lien` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `date_creation` date DEFAULT NULL,
  `id_1` varchar(60) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `questionnaire`
--

INSERT INTO `questionnaire` (`id`, `titre`, `statut`, `actif`, `jeton_lien`, `date_creation`, `id_1`) VALUES
('20e91e2fd46b2a002c3ec853844de641', 'balabilu', 'termine', 0x31, '1332acff14da7c39eaf2ce25af0842f4', '2026-12-17', 'usr_6b2278090cb333.07328193'),
('3b764f253a0e5c665038d53557b7f900', 'crayon', 'publie', 0x31, '05c9d597fe5b7b2367f343f530a82818', '2026-12-17', 'usr_6b2278090cb333.07328193'),
('5165d90987fee0487f571922a05ef80f', 'Php', 'brouillon', 0x30, '76c214633104aaa926b6e488049b4c93', '2026-12-16', 'usr_6b227828712203.51696354'),
('6b742e868420ebccf6b3267fc912018c', 'Culture G-info', 'publie', 0x31, 'a7482df938518b3420f335c4daabe245', '2026-12-17', 'usr_6b2278090cb333.07328193'),
('df6aa014e3bf1ed117198169419f025f', 'pomélo', 'publie', 0x31, '926cf346a2c909f38e739773c1ca5d8d', '2026-12-16', 'usr_6b2278598b7cd6.31239981'),
('e157de84f7235ac66404b2f7e7dd8fb6', 'balabilu', 'termine', 0x31, 'ac2fbc110b710645737c788f17915ad8', '2026-12-17', 'usr_6b2278090cb333.07328193');

-- --------------------------------------------------------

--
-- Table structure for table `reponse`
--
CREATE TABLE `reponse` (
  `id` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `texte_libre` text COLLATE utf8mb4_general_ci,
  `id_1` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `id_2` varchar(50) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reponse`
--

INSERT INTO `reponse` (`id`, `texte_libre`, `id_1`, `id_2`) VALUES
('0cef58390d2dadc6179f79c7d54750dc', NULL, 'cdf30388016d23d0cb543460404ddbc8', 'bda0175e3531e97951e3617874c0062d'),
('a62628f20102f87d4cac6669b61d2aea', NULL, '750ebec6e5f68f7b2eb498bb75a75266', 'b7e51b3bfbe595db5157afd5c38e600d');

-- --------------------------------------------------------

--
-- Table structure for table `utilisateur`
--
CREATE TABLE `utilisateur` (
  `id` varchar(60) COLLATE utf8mb4_general_ci NOT NULL,
  `mail` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `Nom` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Prenom` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Pseudo` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mdp` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `derniere_connexion` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Role` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `actif` varbinary(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `utilisateur`
--

INSERT INTO `utilisateur` (`id`, `mail`, `Nom`, `Prenom`, `Pseudo`, `mdp`, `derniere_connexion`, `Role`, `actif`) VALUES
('usr_6b2278090cb333.07328193', 'victor@gmail.com', 'Michaut', 'victor', 'victor', '$2y$10$98I0HiQ1v0..2rZDo7Ppt.q/U0ARgJXMq22ijKTgAvFOQtXJWDACO', '2026-12-17 11:56:14', 'administrateur', 0x31),
('usr_6b227828712203.51696354', 'alex@gmail.com', 'Tobot', 'alex', 'alex', '$2y$10$OgDDnyTiXsQoTDf4bl4JvOgahPtbzY8V3mwAbN1J3bywtswkKgQq2', '2026-12-16 14:16:11', 'entreprise', 0x30),
('usr_6b2278598b7cd6.31239981', 'lucas@gmail.com', 'Jacquemand', 'lucas', 'lucas', '$2y$10$x.we99I5k0PHz5Y9Ii3afea9qOfpkCdpMvTXb63yo7s4PrJETodO6', '2026-12-17 10:28:04', 'ecole', 0x31),
('usr_6b2278fcb1b402.83168712', 'sacha@gmail.com', 'Wolf', 'sacha', 'sacha', '$2y$10$gdwTK7dGLng/jCMJvO61veZ37L/6fM7e0opEm5p80beiN6x.Jv6yG', '2026-12-17 10:27:11', 'utilisateur', 0x31),
('usr_6b228e1dec2859.48315691', 'julien@gmail.com', 'Poirier', 'julien', 'julien', '$2y$10$N7utiPIp1uis72UYl4DiAuvPm0UYlE/YH3wRR53hDapRbVYcSZ0fG', '2026-12-16 14:22:03', 'ecole', 0x31),
('usr_6b23c260d09076.10828785', 'louis@gmail.com', 'Delforge', 'louis', 'louis', '$2y$10$ZrssFLM147bORXZ1K3jSbuHS.qdrTGkhETAKAhXKmkOaLjrv93DXe', NULL, 'ecole', 0x31),
('usr_6b23c28aaa2872.45037572', 'priya@gmail.com', 'Radjou', 'priya', 'priya', '$2y$10$Kj/D8tVj0LLedWPDJCrQB.yynWIWn41vs295uuIsjfC6FY1GZtOSa', NULL, 'utilisateur', 0x31),
('usr_6b23c2f31a2c85.85666033', 'clement@gmail.com', 'Lachere', 'clément', 'clément', '$2y$10$gLC1qbcQWJO7bjxUBdyA2uYNbzyTpkpbBeU5NjOkpBV5xMSu4Pjpa', NULL, 'utilisateur', 0x31),
('usr_6b23c321668fd8.56341530', 'mathys@gmail.com', 'Huart', 'mathys', 'mathys', '$2y$10$l11msKkPsYKFTMwT0DZBF.HbxktAKwyD8tKYqfiNINsuralzV5jp6', NULL, 'utilisateur', 0x31),
('usr_6b23c39cbffa02.20787899', 'marieve@gmail.com', 'Douine', 'marieve', 'marieve', '$2y$10$b.BDj0TTj/v.vkTTdewD7uUz7Y0oDU/8APnfNTs.OnBKX9yC6vRoW', NULL, 'utilisateur', 0x31),
('usr_6b23c3c3b50249.12993676', 'chonchon@gmail.com', 'Le majestueux', 'chonchon', 'chonchon', '$2y$10$Ck9QpcRaehVypAM8gZpqD.w1hBOHDGmor7ddBEXlryh0dEiA2gO86', NULL, 'entreprise', 0x31),
('usr_6b23cb13cd0781.91754733', 'alexandre@gmail.com', 'Dupont', 'Alexandre', 'Alexandrelebg59', '$2y$10$Cn2cdX9oay1W.tvq0HjdjOgSzcdekgEt0u3ik5txztwhniNSmA1Zi', '2026-12-17 11:44:35', 'utilisateur', 0x31);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `choisit`
--
ALTER TABLE `choisit`
  ADD PRIMARY KEY (`id`,`id_1`),
  ADD KEY `id_1` (`id_1`);

--
-- Indexes for table `option_reponse`
--
ALTER TABLE `option_reponse`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `participation`
--
ALTER TABLE `participation`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_1` (`id_1`),
  ADD KEY `id_2` (`id_2`);

--
-- Indexes for table `propose`
--
ALTER TABLE `propose`
  ADD PRIMARY KEY (`id`,`id_1`),
  ADD KEY `id_1` (`id_1`);

--
-- Indexes for table `question`
--
ALTER TABLE `question`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_1` (`id_1`);

--
-- Indexes for table `questionnaire`
--
ALTER TABLE `questionnaire`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_1` (`id_1`);

--
-- Indexes for table `reponse`
--
ALTER TABLE `reponse`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_1` (`id_1`),
  ADD KEY `id_2` (`id_2`);

--
-- Indexes for table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mail` (`mail`),
  ADD UNIQUE KEY `pseudo_unique` (`Pseudo`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `choisit`
--
ALTER TABLE `choisit`
  ADD CONSTRAINT `choisit_ibfk_1` FOREIGN KEY (`id`) REFERENCES `reponse` (`id`),
  ADD CONSTRAINT `choisit_ibfk_2` FOREIGN KEY (`id_1`) REFERENCES `option_reponse` (`id`);

--
-- Constraints for table `participation`
--
ALTER TABLE `participation`
  ADD CONSTRAINT `participation_ibfk_1` FOREIGN KEY (`id_1`) REFERENCES `questionnaire` (`id`),
  ADD CONSTRAINT `participation_ibfk_2` FOREIGN KEY (`id_2`) REFERENCES `utilisateur` (`id`);

--
-- Constraints for table `propose`
--
ALTER TABLE `propose`
  ADD CONSTRAINT `propose_ibfk_1` FOREIGN KEY (`id`) REFERENCES `question` (`id`),
  ADD CONSTRAINT `propose_ibfk_2` FOREIGN KEY (`id_1`) REFERENCES `option_reponse` (`id`);

--
-- Constraints for table `question`
--
ALTER TABLE `question`
  ADD CONSTRAINT `question_ibfk_1` FOREIGN KEY (`id_1`) REFERENCES `questionnaire` (`id`);

--
-- Constraints for table `questionnaire`
--
ALTER TABLE `questionnaire`
  ADD CONSTRAINT `questionnaire_ibfk_1` FOREIGN KEY (`id_1`) REFERENCES `utilisateur` (`id`);

--
-- Constraints for table `reponse`
--
ALTER TABLE `reponse`
  ADD CONSTRAINT `reponse_ibfk_1` FOREIGN KEY (`id_1`) REFERENCES `participation` (`id`),
  ADD CONSTRAINT `reponse_ibfk_2` FOREIGN KEY (`id_2`) REFERENCES `question` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
