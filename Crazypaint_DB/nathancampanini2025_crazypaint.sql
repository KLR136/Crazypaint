-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: mysql-nathancampanini2025.alwaysdata.net
-- Generation Time: Sep 10, 2025 at 10:29 AM
-- Server version: 10.11.13-MariaDB
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `nathancampanini2025_crazypaint`
--

-- --------------------------------------------------------

--
-- Table structure for table `image`
--

CREATE TABLE `image` (
  `id` int(11) NOT NULL,
  `link` varchar(155) DEFAULT NULL,
  `alt` varchar(50) DEFAULT NULL,
  `difficulty` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `image`
--

INSERT INTO `image` (`id`, `link`, `alt`, `difficulty`) VALUES
(1, 'https://www.lesdentsdelait.com/wp-content/uploads/2022/04/dessin-souris-facile-10-400x333.jpg.avif\r\n', 'souris_avec_noeud-papillon', 1),
(2, 'https://dessins-faciles.fr/wp-content/uploads/2023/07/dessin-facile-chat.png?v=1688926367\r\n', 'chat', 1),
(3, 'https://dessins-faciles.fr/wp-content/uploads/2023/07/dessin-facile-panda.png?v=1688933094\r\n', 'panda', 1),
(4, 'https://dessins-faciles.fr/wp-content/uploads/2023/07/dessin-facile-poisson.png?v=1688933094\r\n', 'poisson', 1),
(5, 'https://dessins-faciles.fr/wp-content/uploads/2023/07/dessin-facile-palourde.png?v=1688927567\r\n', 'palourde', 1),
(7, 'https://cdn.pixabay.com/photo/2025/01/07/21/44/cats-9317796_1280.jpg', '', 2),
(8, 'https://cdn.pixabay.com/photo/2024/12/12/09/50/animals-9262355_1280.jpg', '', 2),
(9, 'https://cdn.pixabay.com/photo/2025/04/21/04/58/guitar-9546520_1280.png', '', 2),
(10, 'https://cdn.pixabay.com/photo/2024/01/27/07/27/ice-cream-8535463_1280.png', '', 2),
(11, 'https://cdn.pixabay.com/photo/2023/09/21/11/30/cat-8266486_1280.jpg', '', 2),
(12, 'https://cdn.pixabay.com/photo/2024/08/30/10/14/cat-9009011_1280.jpg', '', 3),
(13, 'https://cdn.pixabay.com/photo/2022/09/08/18/21/tiktok-7441643_1280.jpg', '', 3),
(14, 'https://cdn.pixabay.com/photo/2025/07/05/02/55/together-9697018_1280.png', '', 3),
(15, 'https://cdn.pixabay.com/photo/2024/01/01/13/55/strong-8481378_1280.jpg', '', 3),
(16, 'https://cdn.pixabay.com/photo/2025/03/19/19/04/man-9481358_1280.jpg', '', 3);

-- --------------------------------------------------------

--
-- Table structure for table `scoreboard`
--

CREATE TABLE `scoreboard` (
  `id` int(11) NOT NULL,
  `score` int(11) DEFAULT NULL,
  `difficulty` int(11) DEFAULT NULL,
  `nickname` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `image`
--
ALTER TABLE `image`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `scoreboard`
--
ALTER TABLE `scoreboard`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `image`
--
ALTER TABLE `image`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
