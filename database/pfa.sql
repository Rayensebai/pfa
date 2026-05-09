-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 05, 2026 at 02:36 PM
-- Server version: 10.6.5-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pfa`
--

-- --------------------------------------------------------

--
-- Table structure for table `administrateur`
--

CREATE TABLE `administrateur` (
  `idadmin` int(11) NOT NULL,
  `mail` varchar(100) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `administrateur`
--

INSERT INTO `administrateur` (`idadmin`, `mail`, `nom`, `prenom`, `password`) VALUES
(1, 'admin1@labo.tn', 'Ben Ali', 'Karim', '$2b$12$hashedpassword001'),
(2, 'admin2@labo.tn', 'Gharbi', 'Sonia', '$2b$12$hashedpassword002'),
(3, 'admin3@labo.tn', 'Mansouri', 'Youssef', '$2b$12$hashedpassword003');

-- --------------------------------------------------------

--
-- Table structure for table `budget`
--

CREATE TABLE `budget` (
  `idbudget` int(11) NOT NULL,
  `montant` decimal(12,2) DEFAULT NULL CHECK (`montant` > 0),
  `datebudget` date NOT NULL,
  `type_budget` varchar(100) DEFAULT NULL,
  `idresp` int(11) NOT NULL,
  `idpr` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `budget`
--

INSERT INTO `budget` (`idbudget`, `montant`, `datebudget`, `type_budget`, `idresp`, `idpr`) VALUES
(1, 150000.00, '2023-01-20', 'Public', 1, 1),
(2, 80000.00, '2022-06-15', 'Privé', 2, 2),
(3, 200000.00, '2023-04-01', 'Européen', 1, 3),
(5, 120000.00, '2023-09-05', 'Mixte', 2, 5);

-- --------------------------------------------------------

--
-- Table structure for table `chercheur`
--

CREATE TABLE `chercheur` (
  `idch` int(11) NOT NULL,
  `mail` varchar(100) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `specialite` varchar(100) DEFAULT NULL,
  `grade` varchar(50) DEFAULT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `chercheur`
--

INSERT INTO `chercheur` (`idch`, `mail`, `nom`, `prenom`, `specialite`, `grade`, `password`) VALUES
(1, 'ch1@labo.tn', 'Ayari', 'Fatma', 'Intelligence Artificielle', 'Maître de Conférences', '$2b$12$hashedpassword007'),
(2, 'ch2@labo.tn', 'Bouzid', 'Omar', 'Cybersécurité', 'Professeur', '$2b$12$hashedpassword008'),
(3, 'ch3@labo.tn', 'Chaabane', 'Ines', 'Bioinformatique', 'Doctorante', '$2b$12$hashedpassword009'),
(4, 'ch4@labo.tn', 'Dridi', 'Sami', 'Energie', 'Maître Assistant', '$2b$12$hashedpassword010'),
(5, 'ch5@labo.tn', 'Elloumi', 'Meriem', 'Robotique', 'Professeur', '$2b$12$hashedpassword011'),
(6, 'ch6@labo.tn', 'Ferchichi', 'Tarek', 'Réseaux', 'Docteur', '$2b$12$hashedpassword012'),
(7, 'rayensebai@labo.tn', 'sebai', 'rayen', 'ai', 'prof', 'rayen123');

-- --------------------------------------------------------

--
-- Table structure for table `equipements`
--

CREATE TABLE `equipements` (
  `ideq` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `etat` varchar(50) DEFAULT NULL CHECK (`etat` in ('Disponible','En panne','En maintenance','Hors service')),
  `date_acquisition` date DEFAULT NULL,
  `cout` decimal(10,2) DEFAULT NULL CHECK (`cout` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `equipements`
--

INSERT INTO `equipements` (`ideq`, `nom`, `etat`, `date_acquisition`, `cout`) VALUES
(1, 'Serveur Dell PowerEdge', 'Disponible', '2021-05-10', 12000.00),
(2, 'Microscope Électronique', 'Disponible', '2020-11-20', 8500.00),
(3, 'Imprimante 3D Ultimaker', 'En maintenance', '2022-03-15', 3200.00),
(4, 'Oscilloscope Numérique', 'Disponible', '2021-08-01', 1500.00),
(5, 'Robot UR5', 'Disponible', '2023-01-05', 45000.00),
(6, 'Station de Travail HP Z8', 'En panne', '2020-06-30', 9800.00),
(7, 'Séquenceur ADN MinION', 'Disponible', '2023-07-12', 6000.00),
(8, 'Drone DJI Matrice 300', 'Hors service', '2019-12-01', 7500.00),
(9, 'pc', 'Disponible', '2025-02-20', 2500.00);

-- --------------------------------------------------------

--
-- Table structure for table `intervention`
--

CREATE TABLE `intervention` (
  `idint` int(11) NOT NULL,
  `date_int` date NOT NULL,
  `description` longtext DEFAULT NULL,
  `idtech` int(11) NOT NULL,
  `ideq` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `intervention`
--

INSERT INTO `intervention` (`idint`, `date_int`, `description`, `idtech`, `ideq`) VALUES
(1, '2024-02-10', 'Remplacement du disque dur défaillant sur le serveur principal.', 1, 1),
(2, '2024-03-05', 'Calibration et nettoyage complet du microscope électronique.', 2, 2),
(3, '2024-04-18', 'Mise à jour firmware et remplacement de la buse imprimante 3D.', 3, 3),
(4, '2024-05-22', 'Diagnostic et réparation de la carte mère de la station de travail HP.', 1, 6),
(5, '2024-06-01', 'Inspection générale et test de sécurité du drone DJI.', 4, 8),
(6, '2024-07-15', 'Installation de mises à jour logicielles sur le serveur Dell.', 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `projet`
--

CREATE TABLE `projet` (
  `idpr` int(11) NOT NULL,
  `nom` varchar(150) NOT NULL,
  `type` varchar(100) DEFAULT NULL,
  `date_debut` date DEFAULT NULL,
  `date_fin` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `projet`
--

INSERT INTO `projet` (`idpr`, `nom`, `type`, `date_debut`, `date_fin`) VALUES
(1, 'Intelligence Artificielle Médicale', 'Recherche', '2023-01-15', '2025-01-15'),
(2, 'Cybersécurité des Systèmes Embarqués', 'Développement', '2022-06-01', '2024-12-31'),
(3, 'Energie Renouvelable et IoT', 'Appliqué', '2023-03-10', '2026-03-10'),
(5, 'Robotique Collaborative', 'Innovation', '2023-09-01', '2025-09-01'),
(6, 'intelligence artificielle', 'Recherche', '2026-05-06', '2026-11-06');

-- --------------------------------------------------------

--
-- Table structure for table `publication`
--

CREATE TABLE `publication` (
  `idpub` int(11) NOT NULL,
  `titre` varchar(200) NOT NULL,
  `datepub` date DEFAULT NULL,
  `type_publication` varchar(100) DEFAULT NULL,
  `idch` int(11) NOT NULL,
  `idpr` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `publication`
--

INSERT INTO `publication` (`idpub`, `titre`, `datepub`, `type_publication`, `idch`, `idpr`) VALUES
(1, 'Deep Learning pour le Diagnostic Médical', '2023-06-15', 'Article', 1, 1),
(2, 'Détection d\'Intrusion par Apprentissage Automatique', '2023-09-20', 'Conférence', 2, 2),
(4, 'Optimisation Énergétique via IoT', '2023-11-11', 'Article', 4, 3),
(5, 'Collaboration Homme-Robot en Milieu Industriel', '2024-03-05', 'Conférence', 5, 5),
(6, 'Sécurité des Protocoles sans Fil', '2024-05-18', 'Article', 6, 2),
(7, 'Réseaux de Neurones pour l\'Analyse d\'Images', '2023-08-25', 'Revue', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `reservation`
--

CREATE TABLE `reservation` (
  `idres` int(11) NOT NULL,
  `dateres` date NOT NULL,
  `date_fin` date DEFAULT NULL,
  `statut` varchar(50) DEFAULT NULL CHECK (`statut` in ('En attente','Confirmée','Annulée','Terminée')),
  `idch` int(11) NOT NULL,
  `ideq` int(11) NOT NULL,
  `idtech` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `reservation`
--

INSERT INTO `reservation` (`idres`, `dateres`, `date_fin`, `statut`, `idch`, `ideq`, `idtech`) VALUES
(1, '2024-03-01', '2024-03-07', 'Terminée', 1, 1, 1),
(2, '2024-04-10', '2024-04-15', 'Terminée', 2, 4, 2),
(3, '2024-05-20', '2024-05-25', 'Confirmée', 3, 7, 3),
(4, '2024-06-01', '2024-06-10', 'Confirmée', 4, 5, 4),
(5, '2024-07-15', '2024-07-20', 'En attente', 5, 2, 1),
(6, '2024-08-01', '2024-08-05', 'Annulée', 6, 3, 2),
(7, '2024-09-10', '2024-09-12', 'En attente', 1, 7, 3);

-- --------------------------------------------------------

--
-- Table structure for table `responsablefin`
--

CREATE TABLE `responsablefin` (
  `idresp` int(11) NOT NULL,
  `mail` varchar(100) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `responsablefin`
--

INSERT INTO `responsablefin` (`idresp`, `mail`, `nom`, `prenom`, `password`) VALUES
(1, 'resp1@labo.tn', 'Trabelsi', 'Nadia', '$2b$12$hashedpassword004'),
(2, 'resp2@labo.tn', 'Jouini', 'Mehdi', '$2b$12$hashedpassword005'),
(3, 'resp3@labo.tn', 'Hamdi', 'Rim', '$2b$12$hashedpassword006');

-- --------------------------------------------------------

--
-- Table structure for table `salaire`
--

CREATE TABLE `salaire` (
  `idsal` int(11) NOT NULL,
  `montant` decimal(10,2) DEFAULT NULL CHECK (`montant` > 0),
  `mois` int(11) DEFAULT NULL CHECK (`mois` between 1 and 12),
  `annee` int(11) DEFAULT NULL CHECK (`annee` >= 2000),
  `idresp` int(11) NOT NULL,
  `idch` int(11) DEFAULT NULL,
  `idtech` int(11) DEFAULT NULL,
  `idadmin` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `salaire`
--

INSERT INTO `salaire` (`idsal`, `montant`, `mois`, `annee`, `idresp`, `idch`, `idtech`, `idadmin`) VALUES
(1, 3200.00, 1, 2024, 1, 1, NULL, NULL),
(2, 4500.00, 1, 2024, 1, 2, NULL, NULL),
(3, 2800.00, 1, 2024, 1, 3, NULL, NULL),
(4, 3100.00, 1, 2024, 1, 4, NULL, NULL),
(5, 4800.00, 1, 2024, 1, 5, NULL, NULL),
(6, 3400.00, 1, 2024, 1, 6, NULL, NULL),
(7, 2200.00, 1, 2024, 2, NULL, 1, NULL),
(8, 2100.00, 1, 2024, 2, NULL, 2, NULL),
(9, 2300.00, 1, 2024, 2, NULL, 3, NULL),
(10, 2150.00, 1, 2024, 2, NULL, 4, NULL),
(11, 2900.00, 1, 2024, 3, NULL, NULL, 1),
(12, 2750.00, 1, 2024, 3, NULL, NULL, 2),
(13, 3000.00, 1, 2024, 3, NULL, NULL, 3);

-- --------------------------------------------------------

--
-- Table structure for table `technicien`
--

CREATE TABLE `technicien` (
  `idtech` int(11) NOT NULL,
  `mail` varchar(100) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `technicien`
--

INSERT INTO `technicien` (`idtech`, `mail`, `nom`, `prenom`, `password`) VALUES
(1, 'tech1@labo.tn', 'Gasmi', 'Ali', '$2b$12$hashedpassword013'),
(2, 'tech2@labo.tn', 'Hamrouni', 'Salma', '$2b$12$hashedpassword014'),
(3, 'tech3@labo.tn', 'Idoudi', 'Bilel', '$2b$12$hashedpassword015'),
(4, 'tech4@labo.tn', 'Jebali', 'Hajer', '$2b$12$hashedpassword016');

-- --------------------------------------------------------

--
-- Table structure for table `travailler`
--

CREATE TABLE `travailler` (
  `idch` int(11) NOT NULL,
  `idpr` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `travailler`
--

INSERT INTO `travailler` (`idch`, `idpr`) VALUES
(1, 1),
(1, 3),
(2, 2),
(4, 3),
(5, 1),
(5, 5),
(6, 2),
(7, 5),
(7, 6);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `administrateur`
--
ALTER TABLE `administrateur`
  ADD PRIMARY KEY (`idadmin`),
  ADD UNIQUE KEY `mail` (`mail`);

--
-- Indexes for table `budget`
--
ALTER TABLE `budget`
  ADD PRIMARY KEY (`idbudget`),
  ADD KEY `idresp_bud_fk` (`idresp`),
  ADD KEY `idpr_bud_fk` (`idpr`);

--
-- Indexes for table `chercheur`
--
ALTER TABLE `chercheur`
  ADD PRIMARY KEY (`idch`),
  ADD UNIQUE KEY `mail` (`mail`);

--
-- Indexes for table `equipements`
--
ALTER TABLE `equipements`
  ADD PRIMARY KEY (`ideq`);

--
-- Indexes for table `intervention`
--
ALTER TABLE `intervention`
  ADD PRIMARY KEY (`idint`),
  ADD KEY `idtech_int_fk` (`idtech`),
  ADD KEY `ideq_int_fk` (`ideq`);

--
-- Indexes for table `projet`
--
ALTER TABLE `projet`
  ADD PRIMARY KEY (`idpr`);

--
-- Indexes for table `publication`
--
ALTER TABLE `publication`
  ADD PRIMARY KEY (`idpub`),
  ADD KEY `idch_pub_fk` (`idch`),
  ADD KEY `idpr_pub_fk` (`idpr`);

--
-- Indexes for table `reservation`
--
ALTER TABLE `reservation`
  ADD PRIMARY KEY (`idres`),
  ADD KEY `idch_res_fk` (`idch`),
  ADD KEY `ideq_res_fk` (`ideq`),
  ADD KEY `idtech_res_fk` (`idtech`);

--
-- Indexes for table `responsablefin`
--
ALTER TABLE `responsablefin`
  ADD PRIMARY KEY (`idresp`),
  ADD UNIQUE KEY `mail` (`mail`);

--
-- Indexes for table `salaire`
--
ALTER TABLE `salaire`
  ADD PRIMARY KEY (`idsal`),
  ADD KEY `idresp_sal_fk` (`idresp`),
  ADD KEY `idch_sal_fk` (`idch`),
  ADD KEY `idtech_sal_fk` (`idtech`),
  ADD KEY `idadmin_sal_fk` (`idadmin`);

--
-- Indexes for table `technicien`
--
ALTER TABLE `technicien`
  ADD PRIMARY KEY (`idtech`),
  ADD UNIQUE KEY `mail` (`mail`);

--
-- Indexes for table `travailler`
--
ALTER TABLE `travailler`
  ADD PRIMARY KEY (`idch`,`idpr`),
  ADD KEY `idpr_trav_fk` (`idpr`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `budget`
--
ALTER TABLE `budget`
  ADD CONSTRAINT `idpr_bud_fk` FOREIGN KEY (`idpr`) REFERENCES `projet` (`idpr`),
  ADD CONSTRAINT `idresp_bud_fk` FOREIGN KEY (`idresp`) REFERENCES `responsablefin` (`idresp`);

--
-- Constraints for table `intervention`
--
ALTER TABLE `intervention`
  ADD CONSTRAINT `ideq_int_fk` FOREIGN KEY (`ideq`) REFERENCES `equipements` (`ideq`),
  ADD CONSTRAINT `idtech_int_fk` FOREIGN KEY (`idtech`) REFERENCES `technicien` (`idtech`);

--
-- Constraints for table `publication`
--
ALTER TABLE `publication`
  ADD CONSTRAINT `idch_pub_fk` FOREIGN KEY (`idch`) REFERENCES `chercheur` (`idch`),
  ADD CONSTRAINT `idpr_pub_fk` FOREIGN KEY (`idpr`) REFERENCES `projet` (`idpr`);

--
-- Constraints for table `reservation`
--
ALTER TABLE `reservation`
  ADD CONSTRAINT `idch_res_fk` FOREIGN KEY (`idch`) REFERENCES `chercheur` (`idch`),
  ADD CONSTRAINT `ideq_res_fk` FOREIGN KEY (`ideq`) REFERENCES `equipements` (`ideq`),
  ADD CONSTRAINT `idtech_res_fk` FOREIGN KEY (`idtech`) REFERENCES `technicien` (`idtech`);

--
-- Constraints for table `salaire`
--
ALTER TABLE `salaire`
  ADD CONSTRAINT `idadmin_sal_fk` FOREIGN KEY (`idadmin`) REFERENCES `administrateur` (`idadmin`),
  ADD CONSTRAINT `idch_sal_fk` FOREIGN KEY (`idch`) REFERENCES `chercheur` (`idch`),
  ADD CONSTRAINT `idresp_sal_fk` FOREIGN KEY (`idresp`) REFERENCES `responsablefin` (`idresp`),
  ADD CONSTRAINT `idtech_sal_fk` FOREIGN KEY (`idtech`) REFERENCES `technicien` (`idtech`);

--
-- Constraints for table `travailler`
--
ALTER TABLE `travailler`
  ADD CONSTRAINT `idch_trav_fk` FOREIGN KEY (`idch`) REFERENCES `chercheur` (`idch`),
  ADD CONSTRAINT `idpr_trav_fk` FOREIGN KEY (`idpr`) REFERENCES `projet` (`idpr`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
