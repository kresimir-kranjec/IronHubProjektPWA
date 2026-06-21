-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 21, 2026 at 11:05 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ironhub`
--

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `id` int(11) NOT NULL,
  `datum` varchar(30) DEFAULT NULL,
  `naslov` varchar(255) DEFAULT NULL,
  `sazetak` text DEFAULT NULL,
  `tekst` text DEFAULT NULL,
  `slika` varchar(255) DEFAULT NULL,
  `kategorija` varchar(50) DEFAULT NULL,
  `arhiva` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `articles`
--

INSERT INTO `articles` (`id`, `datum`, `naslov`, `sazetak`, `tekst`, `slika`, `kategorija`, `arhiva`) VALUES
(1, '21.06.2026.', '5 najboljih vježbi za leđa', 'Izgradite snažnija leđa jednostavnim izborom vertikalnih povlačenja, veslanja i kontroliranih pomoćnih vježbi.', 'Uravnotežen trening leđa kombinira jedno vertikalno povlačenje, jedno horizontalno veslanje i vježbu koja aktivira gornji dio leđa kroz puni raspon pokreta.\n\nPočnite kontroliranim zgibovima ili lat povlačenjem, zatim dodajte veslanje s osloncem za prsa. Držite trup stabilnim i usmjerite pažnju na pokret laktova.', 'back-workout.jpg', 'training', 0),
(2, '20.06.2026.', 'Program potisak-povlačenje-noge za početnike', 'Praktičan trodnevni program za potisne mišiće, povlačne mišiće i noge koji početnicima olakšava oporavak i učenje osnovnih obrazaca pokreta.', 'Program potisak-povlačenje-noge dijeli trening na jednostavne cjeline: potisne mišiće, povlačne mišiće i donji dio tijela. Lako se ponavlja i prilagođava kako tehnika napreduje.\n\nOdaberite nekoliko osnovnih višezglobnih vježbi, koristite umjerene težine i povećavajte volumen tek kada se redovito oporavljate.', 'deadlift.jpg', 'training', 0),
(3, '18.06.2026.', 'Kako izgraditi mišiće', 'Rast mišića dolazi iz postupnog napretka u treningu, dovoljno hrane i oporavka koji odgovara opterećenju.', 'Za izgradnju mišića trenirajte dosljedno vježbama u kojima možete postupno povećavati opterećenje. Ciljajte na kvalitetna ponavljanja i održiv broj zahtjevnih serija tijekom tjedna.\n\nProteini, san i strpljenje važni su jednako kao i trening. Pratite svoje rezultate i uvodite male promjene kroz vrijeme.', 'back-workout.jpg', 'training', 0),
(4, '19.06.2026.', '10 najboljih izvora proteina', 'Kombinacija namirnica životinjskog i biljnog podrijetla olakšava postizanje dnevnog unosa proteina.', 'Jaja, grčki jogurt, piletina, riba, nemasno meso, tofu, grah i leća korisni su izvori proteina. Birajte namirnice koje volite i rasporedite ih kroz obroke.\n\nNajbolji je plan prehrane onaj kojeg se možete držati i tijekom užurbanih tjedana.', 'protein-food.jpg', 'nutrition', 0),
(5, '17.06.2026.', 'Priprema obroka za studente', 'Jednostavne posudice, ponovljivi sastojci i jedno planiranje tjedno olakšavaju zdravu prehranu uz fakultetske obveze.', 'Pripremite izvor proteina, ugljikohidrate i povrće u većim količinama. Spremite obroke u posudice kako bi sljedeći izbor već bio pripremljen.\n\nKoristite fleksibilne kombinacije poput piletine i riže, tjestenine s tunom ili jogurta s voćem za brze doručke.', 'mealprep.jpg', 'nutrition', 0),
(6, '16.06.2026.', 'Što jesti prije treninga', 'Lagani obrok prije treninga treba dati energiju bez osjećaja težine.', 'Odaberite obrok s ugljikohidratima i umjerenom količinom proteina jedan do tri sata prije treninga. Voće, zob, jogurt, riža i nemasni proteini praktičan su izbor.\n\nSmanjite količinu masti i vrlo vlaknastih namirnica kada trenirate ubrzo nakon jela.', 'protein-food.jpg', 'nutrition', 0),
(7, '15.06.2026.', 'Arhivirani nacrt treninga', 'Ovaj arhivirani članak pokazuje kako skriveni sadržaj ostaje dostupan samo administratorima.', 'Administratori mogu arhivirati članke koji ne trebaju biti vidljivi na javnim stranicama kategorija. Ovaj zapis namjerno je skriven od posjetitelja.', 'deadlift.jpg', 'training', 1);

-- --------------------------------------------------------

--
-- Table structure for table `article_likes`
--

CREATE TABLE `article_likes` (
  `article_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `datum_lajka` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `article_likes`
--

INSERT INTO `article_likes` (`article_id`, `user_id`, `datum_lajka`) VALUES
(3, 1, '2026-06-21 22:43:39');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `ime` varchar(50) DEFAULT NULL,
  `prezime` varchar(50) DEFAULT NULL,
  `korisnicko_ime` varchar(50) DEFAULT NULL,
  `lozinka` varchar(255) DEFAULT NULL,
  `razina` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `ime`, `prezime`, `korisnicko_ime`, `lozinka`, `razina`) VALUES
(1, 'Admin', 'IronHub', 'admin', '$2y$10$hR4fqIyYob/GnDKThnPUwOl2e2o6ntB7UTQXmFHCm0N2/917o/U2O', 1),
(5, 'Kreso', 'Kranjec', 'Kranjec', '$2y$10$ftEaENQfHHTHywT6BLReZOyGtIZyUPLbLZrHcWdPGomqmdQYjG55G', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `article_likes`
--
ALTER TABLE `article_likes`
  ADD PRIMARY KEY (`article_id`,`user_id`),
  ADD KEY `fk_article_likes_user` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `korisnicko_ime` (`korisnicko_ime`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `article_likes`
--
ALTER TABLE `article_likes`
  ADD CONSTRAINT `fk_article_likes_article` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_article_likes_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
