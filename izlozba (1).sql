-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 22, 2026 at 10:11 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `izlozba`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `GetStatistikaIzlozbe` (IN `izlozba_id` INT, OUT `broj_firmi` INT, OUT `ukupna_vrednost` DECIMAL(10,2))   BEGIN
    -- 1. Brojanje firmi koje su se prijavile za tu izložbu
    SELECT COUNT(*) INTO broj_firmi 
    FROM prijava 
    WHERE izlozbaId = izlozba_id;

    -- 2. Računanje ukupne vrednosti svih proizvoda (cena * kolicina) za tu izložbu
    SELECT IFNULL(SUM(p.cena * p.kolicina), 0) INTO ukupna_vrednost
    FROM proizvod p
    JOIN prijava pr ON p.prijavaId = pr.prijavaId
    WHERE pr.izlozbaId = izlozba_id;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `korisnik`
--

CREATE TABLE `korisnik` (
  `korisnikId` int(11) NOT NULL,
  `korisnickoIme` varchar(50) NOT NULL,
  `lozinka` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `korisnik`
--

INSERT INTO `korisnik` (`korisnikId`, `korisnickoIme`, `lozinka`) VALUES
(1, 'admin', 'admin123');

-- --------------------------------------------------------

--
-- Table structure for table `prijava`
--

CREATE TABLE `prijava` (
  `prijavaId` int(11) NOT NULL,
  `izlozbaId` int(11) NOT NULL,
  `nazivFirme` varchar(150) NOT NULL,
  `pib` char(9) NOT NULL,
  `adresa` varchar(150) NOT NULL,
  `grad` varchar(100) NOT NULL,
  `telefon` varchar(30) NOT NULL,
  `email` varchar(100) NOT NULL,
  `imeKoordinatora` varchar(50) NOT NULL,
  `prezimeKoordinatora` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prijava`
--

INSERT INTO `prijava` (`prijavaId`, `izlozbaId`, `nazivFirme`, `pib`, `adresa`, `grad`, `telefon`, `email`, `imeKoordinatora`, `prezimeKoordinatora`) VALUES
(1, 1, 'tis', '123456789', 'bg', 'bg', '333', 'ts@gmail.com', 't', 's');

-- --------------------------------------------------------

--
-- Table structure for table `prodajnaizlozba`
--

CREATE TABLE `prodajnaizlozba` (
  `izlozbaId` int(11) NOT NULL,
  `nazivIzlozbe` varchar(150) NOT NULL,
  `mesto` varchar(100) NOT NULL,
  `organizator` varchar(100) NOT NULL,
  `datumIzlozbe` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prodajnaizlozba`
--

INSERT INTO `prodajnaizlozba` (`izlozbaId`, `nazivIzlozbe`, `mesto`, `organizator`, `datumIzlozbe`) VALUES
(1, 'Међународни сајам књига', 'Beograd', 'Београдски Сајам д.о.о.', '2026-10-25'),
(2, 'Сајам Лористов (Лов и риболов)', 'NoviSad', 'Новосадски Сајам АД', '2026-09-12'),
(3, 'Плодови Рађевине', 'Krupanj', 'Продаја домаћих производа', '2026-09-20');

-- --------------------------------------------------------

--
-- Table structure for table `prodajna_izlozba`
--

CREATE TABLE `prodajna_izlozba` (
  `izlozbaId` int(11) NOT NULL,
  `nazivIzlozbe` varchar(150) NOT NULL,
  `mesto` varchar(100) NOT NULL,
  `organizator` varchar(100) NOT NULL,
  `datumIzlozbe` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prodajna_izlozba`
--

INSERT INTO `prodajna_izlozba` (`izlozbaId`, `nazivIzlozbe`, `mesto`, `organizator`, `datumIzlozbe`) VALUES
(1, 'Међународни сајам књига', 'Beograd', 'Београдски Сајам д.о.о.', '2026-10-25'),
(2, 'Сајам Лористов (Лов и риболов)', 'NoviSad', 'Новосадски Сајам АД', '2026-09-12'),
(3, 'Пролећни базар рукотворина', 'Beograd', 'Културни центар БГ', '2026-05-18');

-- --------------------------------------------------------

--
-- Table structure for table `proizvod`
--

CREATE TABLE `proizvod` (
  `proizvodId` int(11) NOT NULL,
  `prijavaId` int(11) NOT NULL,
  `nazivProizvoda` varchar(150) NOT NULL,
  `kategorija` varchar(100) NOT NULL,
  `cena` decimal(10,2) NOT NULL,
  `kolicina` int(11) NOT NULL,
  `opis` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `proizvod`
--

INSERT INTO `proizvod` (`proizvodId`, `prijavaId`, `nazivProizvoda`, `kategorija`, `cena`, `kolicina`, `opis`) VALUES
(1, 1, 'knjiga', 'knjiga', 500.00, 50, 'knjiga je');

-- --------------------------------------------------------

--
-- Stand-in structure for view `vwprijave`
-- (See below for the actual view)
--
CREATE TABLE `vwprijave` (
`prijavaId` int(11)
,`izlozbaId` int(11)
,`nazivFirme` varchar(150)
,`pib` char(9)
,`adresa` varchar(150)
,`grad` varchar(100)
,`telefon` varchar(30)
,`email` varchar(100)
,`imeKoordinatora` varchar(50)
,`prezimeKoordinatora` varchar(50)
,`nazivIzlozbe` varchar(150)
,`mesto` varchar(100)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_prijave_detalji`
-- (See below for the actual view)
--
CREATE TABLE `v_prijave_detalji` (
`prijavaId` int(11)
,`nazivFirme` varchar(150)
,`pib` char(9)
,`grad` varchar(100)
,`telefon` varchar(30)
,`email` varchar(100)
,`nazivIzlozbe` varchar(150)
,`mesto` varchar(100)
);

-- --------------------------------------------------------

--
-- Structure for view `vwprijave`
--
DROP TABLE IF EXISTS `vwprijave`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vwprijave`  AS SELECT `p`.`prijavaId` AS `prijavaId`, `p`.`izlozbaId` AS `izlozbaId`, `p`.`nazivFirme` AS `nazivFirme`, `p`.`pib` AS `pib`, `p`.`adresa` AS `adresa`, `p`.`grad` AS `grad`, `p`.`telefon` AS `telefon`, `p`.`email` AS `email`, `p`.`imeKoordinatora` AS `imeKoordinatora`, `p`.`prezimeKoordinatora` AS `prezimeKoordinatora`, `i`.`nazivIzlozbe` AS `nazivIzlozbe`, `i`.`mesto` AS `mesto` FROM (`prijava` `p` join `prodajnaizlozba` `i` on(`p`.`izlozbaId` = `i`.`izlozbaId`)) ;

-- --------------------------------------------------------

--
-- Structure for view `v_prijave_detalji`
--
DROP TABLE IF EXISTS `v_prijave_detalji`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_prijave_detalji`  AS SELECT `p`.`prijavaId` AS `prijavaId`, `p`.`nazivFirme` AS `nazivFirme`, `p`.`pib` AS `pib`, `p`.`grad` AS `grad`, `p`.`telefon` AS `telefon`, `p`.`email` AS `email`, `i`.`nazivIzlozbe` AS `nazivIzlozbe`, `i`.`mesto` AS `mesto` FROM (`prijava` `p` join `prodajna_izlozba` `i` on(`p`.`izlozbaId` = `i`.`izlozbaId`)) ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `korisnik`
--
ALTER TABLE `korisnik`
  ADD PRIMARY KEY (`korisnikId`),
  ADD UNIQUE KEY `korisnickoIme` (`korisnickoIme`);

--
-- Indexes for table `prijava`
--
ALTER TABLE `prijava`
  ADD PRIMARY KEY (`prijavaId`),
  ADD KEY `izlozbaId` (`izlozbaId`);

--
-- Indexes for table `prodajnaizlozba`
--
ALTER TABLE `prodajnaizlozba`
  ADD PRIMARY KEY (`izlozbaId`);

--
-- Indexes for table `prodajna_izlozba`
--
ALTER TABLE `prodajna_izlozba`
  ADD PRIMARY KEY (`izlozbaId`);

--
-- Indexes for table `proizvod`
--
ALTER TABLE `proizvod`
  ADD PRIMARY KEY (`proizvodId`),
  ADD KEY `prijavaId` (`prijavaId`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `korisnik`
--
ALTER TABLE `korisnik`
  MODIFY `korisnikId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `prijava`
--
ALTER TABLE `prijava`
  MODIFY `prijavaId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `prodajnaizlozba`
--
ALTER TABLE `prodajnaizlozba`
  MODIFY `izlozbaId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `prodajna_izlozba`
--
ALTER TABLE `prodajna_izlozba`
  MODIFY `izlozbaId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `proizvod`
--
ALTER TABLE `proizvod`
  MODIFY `proizvodId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `prijava`
--
ALTER TABLE `prijava`
  ADD CONSTRAINT `prijava_ibfk_1` FOREIGN KEY (`izlozbaId`) REFERENCES `prodajnaizlozba` (`izlozbaId`) ON UPDATE CASCADE;

--
-- Constraints for table `proizvod`
--
ALTER TABLE `proizvod`
  ADD CONSTRAINT `proizvod_ibfk_1` FOREIGN KEY (`prijavaId`) REFERENCES `prijava` (`prijavaId`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
