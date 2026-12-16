-- phpMyAdmin SQL Dump
-- version 6.0.0-dev+20261020.2c66fc86b6
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 14, 2026 at 02:37 PM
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
-- Table structure for table `participation`
--
CREATE TABLE `participation` (
  `id` varchar(50) NOT NULL,
  `date_` date NOT NULL,
  `note` int NOT NULL,
  `id_1` varchar(50) NOT NULL,
  `id_2` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `questionnaire`
--
CREATE TABLE `questionnaire` (
  `id` varchar(50) NOT NULL,
  `titre` varchar(50) DEFAULT NULL,
  `statut` varchar(50) DEFAULT NULL,
  `actif` varbinary(50) DEFAULT NULL,
  `jeton_lien` varchar(50) DEFAULT NULL,
  `date_création` date DEFAULT NULL,
  `vérification_réponse` varchar(50) DEFAULT NULL,
  `id_1` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--
CREATE TABLE `questions` (
  `id` varchar(50) NOT NULL,
  `énoncé` varchar(50) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `points` varchar(50) DEFAULT NULL,
  `ordre` varchar(50) DEFAULT NULL,
  `id_1` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `réponse`
--
CREATE TABLE `réponse` (
  `id` varchar(50) NOT NULL,
  `texte_libre` varchar(50) DEFAULT NULL,
  `id_1` varchar(50) NOT NULL,
  `id_2` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `utilisateur`
--
CREATE TABLE `utilisateur` (
  `id` varchar(60) NOT NULL,
  `mail` varchar(200) NOT NULL,
  `Nom` varchar(50) DEFAULT NULL,
  `Prénom` varchar(50) DEFAULT NULL,
  `mdp` varchar(200) NOT NULL,
  `dernière_connexion` varchar(50) DEFAULT NULL,
  `Rôle` varchar(50) NOT NULL,
  `actif` varbinary(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `participation`
--
ALTER TABLE `participation`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_1` (`id_1`),
  ADD KEY `id_2` (`id_2`);

--
-- Indexes for table `questionnaire`
--
ALTER TABLE `questionnaire`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_1` (`id_1`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_1` (`id_1`);

--
-- Indexes for table `réponse`
--
ALTER TABLE `réponse`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_1` (`id_1`),
  ADD KEY `id_2` (`id_2`);

--
-- Indexes for table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mail` (`mail`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `participation`
--
ALTER TABLE `participation`
  ADD CONSTRAINT `participation_ibfk_1` FOREIGN KEY (`id_1`) REFERENCES `questionnaire` (`id`),
  ADD CONSTRAINT `participation_ibfk_2` FOREIGN KEY (`id_2`) REFERENCES `utilisateur` (`id`);

--
-- Constraints for table `questionnaire`
--
ALTER TABLE `questionnaire`
  ADD CONSTRAINT `questionnaire_ibfk_1` FOREIGN KEY (`id_1`) REFERENCES `utilisateur` (`id`);

--
-- Constraints for table `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `questions_ibfk_1` FOREIGN KEY (`id_1`) REFERENCES `questionnaire` (`id`);

--
-- Constraints for table `réponse`
--
ALTER TABLE `réponse`
  ADD CONSTRAINT `réponse_ibfk_1` FOREIGN KEY (`id_1`) REFERENCES `participation` (`id`),
  ADD CONSTRAINT `réponse_ibfk_2` FOREIGN KEY (`id_2`) REFERENCES `questions` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
