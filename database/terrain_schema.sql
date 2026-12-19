-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: terrain
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `equipe`
--

DROP TABLE IF EXISTS `equipe`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `equipe` (
  `idEquipe` int(11) NOT NULL AUTO_INCREMENT,
  `idMatch` int(20) NOT NULL,
  `nomEquipe` varchar(20) NOT NULL,
  `type` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`idEquipe`),
  KEY `idMatch` (`idMatch`)
) ENGINE=InnoDB AUTO_INCREMENT=82 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `gps_data`
--

DROP TABLE IF EXISTS `gps_data`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `gps_data` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `latitude` varchar(20) DEFAULT NULL,
  `longitude` varchar(20) DEFAULT NULL,
  `speed` float DEFAULT NULL,
  `altitude` float DEFAULT NULL,
  `timestamp_utc` time DEFAULT NULL,
  `date_utc` date DEFAULT NULL,
  `idJoueur` int(50) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idJoueur` (`idJoueur`)
) ENGINE=InnoDB AUTO_INCREMENT=1022 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `joueur`
--

DROP TABLE IF EXISTS `joueur`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `joueur` (
  `idJoueur` int(11) NOT NULL AUTO_INCREMENT,
  `nomJoueur` varchar(50) NOT NULL,
  `prenomJoueur` varchar(20) NOT NULL,
  `idEquipe2` int(50) NOT NULL,
  `idEquipe1` int(50) NOT NULL,
  `selectionne` tinyint(1) DEFAULT 0,
  `idMatch` int(50) NOT NULL,
  `equipeNumero` tinyint(1) DEFAULT NULL,
  `idEquipe` int(50) NOT NULL,
  `numeroJoueur` int(11) DEFAULT NULL,
  PRIMARY KEY (`idJoueur`),
  UNIQUE KEY `nomJoueur` (`nomJoueur`),
  KEY `idEquipe2` (`idEquipe2`,`idEquipe1`),
  KEY `idMatch` (`idMatch`),
  KEY `idEquipe` (`idEquipe`)
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `joueur_equipe`
--

DROP TABLE IF EXISTS `joueur_equipe`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `joueur_equipe` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idJoueur` int(11) NOT NULL,
  `idEquipe` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idJoueur` (`idJoueur`),
  KEY `idEquipe` (`idEquipe`),
  CONSTRAINT `joueur_equipe_ibfk_1` FOREIGN KEY (`idJoueur`) REFERENCES `joueur` (`idJoueur`),
  CONSTRAINT `joueur_equipe_ibfk_2` FOREIGN KEY (`idEquipe`) REFERENCES `equipe` (`idEquipe`)
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `joueurs_matchs_equipes`
--

DROP TABLE IF EXISTS `joueurs_matchs_equipes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `joueurs_matchs_equipes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idMatch` int(11) NOT NULL,
  `idJoueur` int(11) NOT NULL,
  `equipe` enum('equipe1','equipe2') NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idMatch` (`idMatch`),
  KEY `idJoueur` (`idJoueur`),
  CONSTRAINT `joueurs_matchs_equipes_ibfk_1` FOREIGN KEY (`idMatch`) REFERENCES `match_teams` (`idMatch`),
  CONSTRAINT `joueurs_matchs_equipes_ibfk_2` FOREIGN KEY (`idJoueur`) REFERENCES `joueur` (`idJoueur`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `match_teams`
--

DROP TABLE IF EXISTS `match_teams`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `match_teams` (
  `idMatch` int(11) NOT NULL AUTO_INCREMENT,
  `nomEquipe1` varchar(100) NOT NULL,
  `nomEquipe2` varchar(100) NOT NULL,
  PRIMARY KEY (`idMatch`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `matchs`
--

DROP TABLE IF EXISTS `matchs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `matchs` (
  `idMatch` int(11) NOT NULL AUTO_INCREMENT,
  `dateMatch` date NOT NULL,
  `nomMatch` varchar(250) NOT NULL,
  `heureMatch` time NOT NULL,
  `score1` int(11) NOT NULL,
  `score2` int(11) NOT NULL,
  `horodatageScore` datetime DEFAULT current_timestamp(),
  `idScore` int(11) NOT NULL,
  `idEquipe1` int(50) NOT NULL,
  `idEquipe2` int(20) NOT NULL,
  `idTournoi` int(20) NOT NULL,
  PRIMARY KEY (`idMatch`),
  UNIQUE KEY `nomMatch` (`nomMatch`),
  KEY `idScore` (`idScore`),
  KEY `idEquipe1` (`idEquipe1`,`idEquipe2`),
  KEY `idTournoi` (`idTournoi`)
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `organisation`
--

DROP TABLE IF EXISTS `organisation`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `organisation` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `temperature` float NOT NULL,
  `humidite` float NOT NULL,
  `date_enregistrement` datetime DEFAULT current_timestamp(),
  `date_envoi` date DEFAULT current_timestamp(),
  `heure_envoi` time NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1095 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `scores`
--

DROP TABLE IF EXISTS `scores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `scores` (
  `idScore` int(11) NOT NULL AUTO_INCREMENT,
  `score1` int(11) NOT NULL,
  `score2` int(11) NOT NULL,
  `horodatage` datetime DEFAULT current_timestamp(),
  `idMatch` int(20) NOT NULL,
  PRIMARY KEY (`idScore`),
  UNIQUE KEY `idMatch_2` (`idMatch`),
  KEY `idMatch` (`idMatch`)
) ENGINE=InnoDB AUTO_INCREMENT=96 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `tournoi`
--

DROP TABLE IF EXISTS `tournoi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tournoi` (
  `idTournoi` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `dateTournoi` date NOT NULL,
  PRIMARY KEY (`idTournoi`),
  UNIQUE KEY `nom` (`nom`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user` (
  `idUser` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL,
  `confirmed` tinyint(1) DEFAULT NULL,
  PRIMARY KEY (`idUser`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `email_2` (`email`),
  UNIQUE KEY `email_3` (`email`),
  UNIQUE KEY `email_4` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-19 11:03:23
