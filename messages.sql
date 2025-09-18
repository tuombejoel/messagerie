-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 01 sep. 2025 à 16:44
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
-- Structure de la table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `conversation_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `messages`
--

INSERT INTO `messages` (`id`, `conversation_id`, `sender_id`, `content`, `created_at`, `is_read`) VALUES
(1, 1, 1, 'Bonjour ! Comment ça va ?', '2025-08-31 12:08:00', 1),
(2, 1, 22, 'Salut ! Ça va bien, et toi ?', '2025-08-31 12:09:00', 1),
(3, 2, 22, 'Rendez-vous à 15h00 pour la réunion.', '2025-08-31 12:20:00', 1),
(4, 2, 17, 'C\'est noté, je serai là.', '2025-08-31 12:21:00', 1),
(5, 3, 17, 'J\'ai besoin de ton aide pour le projet.', '2025-09-01 06:05:00', 1),
(6, 3, 1, 'Bien sûr, dis-moi ce que je peux faire.', '2025-09-01 06:06:00', 1),
(7, 4, 1, 'Les documents sont prêts.', '2025-09-01 06:08:00', 1),
(8, 4, 14, 'Merci beaucoup !', '2025-09-01 06:09:00', 1),
(9, 5, 1, 'Pouvez-vous confirmer la réception de l\'email ?', '2025-09-01 06:12:00', 1),
(10, 5, 18, 'Email reçu, merci.', '2025-09-01 06:13:00', 1),
(11, 6, 1, 'hey', '2025-09-01 09:21:37', 0),
(12, 7, 1, 'bonjour comptable', '2025-09-01 09:25:06', 0),
(13, 8, 1, 'jackson', '2025-09-01 09:25:35', 0),
(14, 9, 22, 'hey je t\'adore', '2025-09-01 09:39:59', 1),
(15, 3, 17, 'm\'aide à le corriger', '2025-09-01 11:14:35', 1),
(16, 3, 1, 't\'inquite pas je vais le faire tout de sute', '2025-09-01 11:15:49', 0),
(17, 3, 17, 'je reste en attente', '2025-09-01 11:19:59', 1),
(18, 1, 1, 'et ca va parfetement bien', '2025-09-01 11:20:58', 1),
(19, 1, 22, 'bonne journee', '2025-09-01 11:21:45', 1),
(20, 1, 1, 'merci', '2025-09-01 11:22:12', 1),
(21, 1, 1, 'bonsoir je voudrait preparer', '2025-09-01 12:26:30', 1),
(22, 1, 22, 'oh bien sur anza piga ju niko na njala sana', '2025-09-01 13:04:17', 1),
(23, 1, 1, 'sawa ngoya niende konga moto', '2025-09-01 13:04:47', 1),
(24, 1, 22, 'ndiyo niku kalanga hu maragi kidogo nauna songa', '2025-09-01 13:05:22', 1),
(25, 1, 1, 'bien nausisahau kama il faut uende sagisha', '2025-09-01 13:05:55', 1),
(26, 9, 22, 'bonjour', '2025-09-01 13:08:33', 1),
(27, 9, 16, 'oui bonjour je suis l\'admin du complexe scolaire amani! dite moi en quoi puis-je vous aider', '2025-09-01 13:11:04', 1);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `conversation_id` (`conversation_id`),
  ADD KEY `sender_id` (`sender_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`sender_id`) REFERENCES `utilisateurs` (`id_util`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
