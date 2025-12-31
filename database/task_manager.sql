-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 31 déc. 2025 à 11:21
-- Version du serveur : 10.4.20-MariaDB
-- Version de PHP : 8.0.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `task_manager`
--

-- --------------------------------------------------------

--
-- Structure de la table `tasks`
--

CREATE TABLE `tasks` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('en cours','terminée') NOT NULL DEFAULT 'en cours',
  `user_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `tasks`
--

INSERT INTO `tasks` (`id`, `title`, `description`, `status`, `user_id`, `created_at`) VALUES
(2, 'tache1', 'essai', 'terminée', 1, '2025-12-28 17:46:00'),
(4, 'foot', '18h45', 'terminée', 1, '2025-12-28 17:57:27'),
(5, 'nettoyer', '12h50', 'terminée', 4, '2025-12-28 19:37:36'),
(6, 'tache1', 'essayerrrr', 'en cours', 2, '2025-12-28 19:39:54'),
(8, 'tache234', 'nnnnnnnnn', 'terminée', 3, '2025-12-28 19:41:39'),
(10, 'ouz1', 'tache de ousmane', 'terminée', 6, '2025-12-30 13:17:46'),
(11, 'alpha1', 'diallo1', 'en cours', 5, '2025-12-30 13:37:48'),
(12, 'alpha2', 'diallo2', 'en cours', 5, '2025-12-30 13:37:55'),
(13, 'jouer au foot', '20h', 'terminée', 3, '2025-12-30 13:40:33'),
(14, 'jouer au tennis', '10h', 'terminée', 3, '2025-12-30 13:40:48'),
(15, 'ouz2', 'tache de ouz', 'en cours', 6, '2025-12-30 14:03:36'),
(16, 'mediter', '05h', 'en cours', 6, '2025-12-30 23:02:59');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'admin', 'f865b53623b121fd34ee5426c792e5c33af8c227', 'admin'),
(2, 'user1', '95c946bf622ef93b0a211cd0fd028dfdfcf7e39e', 'user'),
(3, 'user2', '95c946bf622ef93b0a211cd0fd028dfdfcf7e39e', 'user'),
(4, 'admin2', 'f865b53623b121fd34ee5426c792e5c33af8c227', 'admin'),
(5, 'Alpha', 'f865b53623b121fd34ee5426c792e5c33af8c227', 'admin'),
(6, 'Ousmane', '95c946bf622ef93b0a211cd0fd028dfdfcf7e39e', 'user');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
