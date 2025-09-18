-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 01 sep. 2025 à 16:47
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `gestion_ecole`
--

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id_util` int(11) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `id_role` int(11) DEFAULT NULL,
  `statut` enum('actif','inactif') DEFAULT 'actif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id_util`, `email`, `mot_de_passe`, `id_role`, `statut`) VALUES
(1, 'gato@gmail.com', '$2y$10$9EddqWlbEzKrArSsdnecmOYwWmSaPpQFn3ifgwI2XIVZdTIITRSTm', 4, 'actif'),
(12, 'ngabo@gmail.com', '$2y$10$CjlirL5xFVuJYpRr84TkSO6XJ90Hl1ASr2H0iLjbOjMITuSlwByhK', 4, 'actif'),
(14, 'jackson@gmail.com', '$2y$10$jnixeCA0TjO/mD5QriQT0.LEyX.vnjL1eqtQrH1NpgDbj6VDh8bPO', 4, 'actif'),
(15, 'comptable@gmai.com', '$2y$10$OTvwndTh42W/IK4CW4PLMOXljJc/yexJ4Q6XNUBxb69LdsIloQqKW', 3, 'actif'),
(16, 'admin@gmail.com', '$2y$10$Q7edQ1q4PCp6wJpmqFBLduP2BvMDqHATbxjuv1h.G2txlIYzMZ8.a', 1, 'actif'),
(17, 'secretaire@gmail.com', '$2y$10$S3WK/qZv0nHE9jhh507YceFUG.Ey2LDW1oa2bw4SvO2xHJ9XpLZUa', 5, 'actif'),
(18, 'prefet@gmail.com', '$2y$10$OHGtmdgkMECi4nLBizp3luCU2VjUZRb0bSYvO4rQ/plo/N4YcVlBC', 8, 'actif'),
(19, 'primaire@gmail.com', '$2y$10$Xhxgm0M7yV5loNQXjfmcFOHRJZgvAl1djkFhmn69H.rKZMCU4Ojtq', 7, 'actif'),
(20, 'maternelle@gmail.com', '$2y$10$SOV6e94HWqDicOkc66hR0.rGNb1wiSGQOrrVhVJjCwF0tSByxqYXa', 6, 'actif'),
(22, 'tuombejoel@gmail.com', '$2y$10$EdyT3VyaRV9Avah4Gh5exOMsR8U6ADjBKUpdKalfS1puZ0Y.HCPci', 1, 'actif');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id_util`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `id_role` (`id_role`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id_util` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD CONSTRAINT `utilisateurs_ibfk_1` FOREIGN KEY (`id_role`) REFERENCES `roles` (`id_role`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
