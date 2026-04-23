-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Počítač: sql8.endora.cz
-- Vytvořeno: Pát 30. led 2026, 12:54
-- Verze serveru: 10.5.29-MariaDB-ubu2004-log
-- Verze PHP: 8.1.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Databáze: `drackov`
--

-- --------------------------------------------------------

--
-- Struktura tabulky `DiscountCodes`
--

DROP TABLE IF EXISTS `DiscountCodes`;
CREATE TABLE `DiscountCodes` (
  `Id` int(11) NOT NULL,
  `Code` varchar(48) NOT NULL,
  `Discount` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_czech_ci;

--
-- Vypisuji data pro tabulku `DiscountCodes`
--

INSERT INTO `DiscountCodes` (`Id`, `Code`, `Discount`) VALUES
(3, 'tiktok5', 5),
(4, 'instagram5', 5),
(5, 'drackov5', 5);

-- --------------------------------------------------------

--
-- Struktura tabulky `EshopOrder`
--

DROP TABLE IF EXISTS `EshopOrder`;
CREATE TABLE `EshopOrder` (
  `Id` int(11) NOT NULL,
  `Date` timestamp NOT NULL DEFAULT current_timestamp(),
  `Email` varchar(48) NOT NULL,
  `Name` varchar(48) NOT NULL,
  `Surname` varchar(48) NOT NULL,
  `Phone` varchar(48) NOT NULL,
  `Address` varchar(48) NOT NULL,
  `City` varchar(48) NOT NULL,
  `Zip` varchar(48) NOT NULL,
  `Note` varchar(300) NOT NULL,
  `ShipmentType` varchar(300) NOT NULL,
  `Payment` varchar(48) NOT NULL,
  `DiscountCode` varchar(48) NOT NULL,
  `Price` float NOT NULL,
  `Discount` float NOT NULL,
  `ShipmentPrice` float NOT NULL,
  `OrderSum` float NOT NULL,
  `Paid` tinyint(1) NOT NULL,
  `Resolved` int(11) NOT NULL,
  `transactionId` varchar(48) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_czech_ci;

--
-- Vypisuji data pro tabulku `EshopOrder`
--


INSERT INTO `EshopOrder` (`Id`, `Date`, `Email`, `Name`, `Surname`, `Phone`, `Address`, `City`, `Zip`, `Note`, `ShipmentType`, `Payment`, `DiscountCode`, `Price`, `Discount`, `ShipmentPrice`, `OrderSum`, `Paid`, `Resolved`, `transactionId`) VALUES 
(1, '2026-01-10 10:00:00', 'jan.novak@example.com', 'Jan', 'Novák', '777111222', 'Lipová 11', 'Praha', '11000', '', 'Zásilkovna', 'Card', '', 290, 0, 90, 380, 1, 1, 'TXN-20260110-001'),
(2, '2026-01-15 14:30:00', 'petr.svoboda@example.com', 'Petr', 'Svoboda', '777222333', 'Růžová 5', 'Brno', '60200', '', 'PPL', 'Transfer', 'SALE10', 390, 39, 100, 451, 1, 1, 'TXN-20260115-002'),
(3, '2026-01-25 09:15:00', 'eva.dvorakova@example.com', 'Eva', 'Dvořáková', '777333444', 'Polní 8', 'Ostrava', '70800', 'Pozor na křehké', 'Zásilkovna', 'Card', '', 190, 0, 90, 280, 1, 1, 'TXN-20260125-003'),
(4, '2026-02-05 11:20:00', 'martin.cerny@example.com', 'Martin', 'Černý', '777444555', 'Lesní 3', 'Plzeň', '30100', '', 'PPL', 'Card', '', 490, 0, 100, 590, 1, 1, 'TXN-20260205-004'),
(5, '2026-02-14 16:45:00', 'lucie.prochazkova@example.com', 'Lucie', 'Procházková', '777555666', 'Zahradní 12', 'Liberec', '46001', '', 'Zásilkovna', 'Transfer', '', 250, 0, 90, 340, 1, 1, 'TXN-20260214-005'),
(6, '2026-02-22 08:30:00', 'tomas.kucera@example.com', 'Tomáš', 'Kučera', '777666777', 'Mírová 6', 'Olomouc', '77900', '', 'PPL', 'Card', 'DRACKOV5', 330, 16.5, 100, 413.5, 1, 1, 'TXN-20260222-006'),
(7, '2026-03-03 13:10:00', 'jana.vesela@example.com', 'Jana', 'Veselá', '777777888', 'Krátká 4', 'Hradec Králové', '50002', '', 'Zásilkovna', 'Card', '', 390, 0, 90, 480, 1, 1, 'TXN-20260303-007'),
(8, '2026-03-12 15:55:00', 'michal.krejci@example.com', 'Michal', 'Krejčí', '777888999', 'Dlouhá 20', 'Pardubice', '53002', '', 'PPL', 'Transfer', '', 290, 0, 100, 390, 1, 0, 'TXN-20260312-008'),
(9, '2026-03-24 10:00:00', 'zuzana.horakova@example.com', 'Zuzana', 'Horáková', '777999000', 'Smrková 7', 'Zlín', '76001', 'Prosím doručit dopoledne', 'Messenger', 'Cod', '', 450, 0, 120, 570, 0, 0, 'TXN-20260324-009'),
(100, '2026-04-02 14:30:00', 'jan.novak2@email.cz', 'Jan', 'Novák', '737123456', 'Lipová 44', 'Brno', '60200', '', 'Zásilkovna', 'Card', '', 290, 0, 79, 369, 1, 0, 'TXN-20260402-231'),
(101, '2026-04-08 10:15:00', 'eva.svobodova@post.cz', 'Eva', 'Svobodová', '608987654', 'Dlouhá 12', 'Praha', '13000', 'Prosím volat předem', 'PPL', 'Card', '', 390, 0, 99, 489, 1, 0, 'TXN-20260408-552'),
(102, '2026-04-15 16:45:00', 'martin.dvorak@gmail.com', 'Martin', 'Dvořák', '775555444', 'nám. Míru 5', 'Plzeň', '30100', '', 'Zásilkovna', 'Transfer', '', 450, 0, 79, 529, 1, 0, 'TXN-20260415-883'),
(103, '2026-04-22 09:00:00', 'lucie.mala@seznam.cz', 'Lucie', 'Malá', '720111222', 'Zahradní 8', 'Ostrava', '70800', '', 'PPL', 'Card', '', 330, 0, 99, 429, 1, 0, 'TXN-20260422-104'),
(104, '2026-05-01 09:00:00', 'josef.maly@seznam.cz', 'Josef', 'Malý', '720111333', 'Dlouhá 1', 'Brno', '60200', '', 'PPL', 'Card', '', 540, 0, 99, 639, 1, 0, 'TXN-20260422-105'),
(105, '2026-05-01 11:30:00', 'petra.nova@email.cz', 'Petra', 'Nová', '720111444', 'Krátká 2', 'Praha', '11000', '', 'Zásilkovna', 'Card', '', 290, 0, 79, 369, 1, 0, 'TXN-20260422-106'),
(106, '2026-05-01 14:15:00', 'karel.stary@post.cz', 'Karel', 'Starý', '720111555', 'Polní 3', 'Ostrava', '70800', '', 'PPL', 'Card', '', 450, 0, 99, 549, 1, 0, 'TXN-20260422-107'),
(107, '2026-05-01 16:45:00', 'jana.modra@seznam.cz', 'Jana', 'Modrá', '720111666', 'Zahradní 4', 'Olomouc', '77900', '', 'Zásilkovna', 'Transfer', '', 330, 0, 79, 409, 1, 0, 'TXN-20260422-108'),
(108, '2026-05-01 19:20:00', 'tomas.bily@gmail.com', 'Tomáš', 'Bílý', '720111777', 'Lesní 5', 'Liberec', '46001', '', 'PPL', 'Card', '', 390, 0, 99, 489, 1, 0, 'TXN-20260422-109'),
(109, '2026-05-02 10:00:00', 'pavel.zeleny@email.cz', 'Pavel', 'Zelený', '720111888', 'Hlavní 6', 'Plzeň', '30100', '', 'Zásilkovna', 'Card', '', 490, 0, 79, 569, 1, 0, 'TXN-20260422-110'),
(110, '2026-05-02 12:30:00', 'alena.zluta@post.cz', 'Alena', 'Žlutá', '720111999', 'Nová 7', 'Zlín', '76001', '', 'PPL', 'Card', '', 550, 0, 99, 649, 1, 0, 'TXN-20260422-111'),
(111, '2026-05-02 15:15:00', 'milan.cerveny@seznam.cz', 'Milan', 'Červený', '720222111', 'Stará 8', 'Jihlava', '58601', '', 'Zásilkovna', 'Transfer', '', 450, 0, 79, 529, 1, 0, 'TXN-20260422-112'),
(112, '2026-05-02 18:00:00', 'ivana.fialova@gmail.com', 'Ivana', 'Fialová', '720222333', 'Luční 10', 'Most', '43401', '', 'PPL', 'Card', '', 390, 0, 99, 489, 1, 0, 'TXN-20260422-113'),
(113, '2026-05-02 20:45:00', 'robert.hnedy@email.cz', 'Robert', 'Hnědý', '720222444', 'Sadová 11', 'Opava', '74601', '', 'Zásilkovna', 'Card', '', 290, 0, 79, 369, 1, 0, 'TXN-20260422-114'),
(114, '2026-05-03 08:30:00', 'simona.ruzova@seznam.cz', 'Simona', 'Růžová', '720222555', 'Potoční 12', 'Kladno', '27201', '', 'PPL', 'Card', '', 1890, 0, 0, 1890, 1, 0, 'TXN-20260422-115'),
(115, '2026-05-03 11:20:00', 'pavel.kucera@email.cz', 'Pavel', 'Kučera', '603333222', 'Hlavní 100', 'Liberec', '46001', '', 'Zásilkovna', 'Card', '', 990, 0, 79, 1069, 1, 0, 'TXN-20260503-665'),
(116, '2026-05-03 14:10:00', 'petra.vesela@gmail.com', 'Petra', 'Veselá', '720222666', 'Slunná 13', 'Lanškroun', '56301', '', 'Osobní odběr', 'Card', '', 350, 0, 0, 350, 1, 0, 'TXN-20260503-666'),
(117, '2026-05-03 16:45:00', 'lukas.novotny@post.cz', 'Lukáš', 'Novotný', '720222777', 'Úzká 14', 'Ústí n. L.', '40001', '', 'Zásilkovna', 'Transfer', '', 490, 0, 79, 569, 1, 0, 'TXN-20260503-667'),
(118, '2026-05-03 19:30:00', 'jana.kralova@seznam.cz', 'Jana', 'Králová', '720222888', 'Obchodní 15', 'Pardubice', '53002', '', 'PPL', 'Card', '', 330, 0, 99, 429, 1, 0, 'TXN-20260503-668');


--
-- Struktura tabulky `Events`
--

DROP TABLE IF EXISTS `Events`;
CREATE TABLE `Events` (
  `ID` int(11) NOT NULL,
  `Name` varchar(48) NOT NULL,
  `City` varchar(48) NOT NULL,
  `Date` date NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_czech_ci;

--
-- Vypisuji data pro tabulku `Events`
--

INSERT INTO `Events` (`ID`, `Name`, `City`, `Date`) VALUES
(1, 'Hustopečské ostatky', 'Hustopeče', '2025-02-01'),
(2, 'Fler jarmark Géčko', 'Ostrava', '2025-02-15'),
(3, 'Fler jarmark Šantovka', 'Olomouc', '2025-02-21'),
(4, 'Masopust na Špilberku', 'Špilberk, Brno od 10 do 20 hod.', '2025-03-01'),
(5, 'ZBÝŠOVSKÝ JOSEFSKÝ JARMARK', ' Zbýšov | kraj: Jihomoravský od 9 hod.', '2025-03-15'),
(6, 'JOSEFSKÝ TRH v Dolním Bousově', 'náměstí T.G.M Dolní Bousov, od 9 hod.', '2025-03-22'),
(7, 'Sedláci u Chlumce - trhy', 'Klicperovo náměstí | 50351 Chlumec nad Cidlinou ', '2025-03-29'),
(8, 'Velikonoční jarmark na Štěrbově Vile na Přehradě', 'Na Štěrbově Vile, na přehradě Les Království od ', '2025-04-06'),
(9, 'Velikonoční trhy Jeseník', 'od 9 do 16 hod', '2025-04-18'),
(10, 'Velikonoční jarmark Seč', 'Od 12 do 16 hod.', '2025-04-19'),
(11, 'Velikonoce v Přerově', 'od 10 do 17 hod.', '2025-04-20'),
(12, 'Farmářské trhy na zámku Hrádek u Nechanic', 'od 9 do 16 hod.', '2025-04-20'),
(13, 'Farmářské trhy na zámku Hrádek u Nechanic', 'od 9 do 16 hod.', '2025-04-20'),
(14, 'Hlinsko Svatojiřský jarmark', 'od 9 do 17 hod.', '2025-04-26'),
(15, 'Otevírání turistické sezony', 'Zruč nad Sázavou od 10 hod. do 17 hod.', '2025-04-26'),
(16, 'Pouť Brušpek', 'od 9 do 17 hod.', '2025-04-27'),
(17, 'Majáles Dvoře Králové nad Labem', 'Od pátku 30.4. do 1.5.2025 od 10 do 17 hod.', '2025-04-30'),
(18, 'Vlašim Májové slavnosti', 'od 9.30 do 17 hod.', '2025-05-01'),
(19, 'Jihlava májový jarmark', 'Od 10 do 18 hod.', '2025-05-02'),
(20, 'Hlinsko veselý kopec- Hrnčířská sobota', 'Od 8 do 17 hod.', '2025-05-03'),
(21, 'Zahájení lázeňské sezóny Poděbrady', 'od 9.5. do 11.5.2025,  9 až 17 hod.', '2025-05-09'),
(22, 'Miroslav jarmarka food festival', 'od 11 do 18 hod.', '2025-05-17'),
(23, '30. bitva v Kolíně', 'od 11 do 18 hod.', '2025-05-24'),
(24, 'Dobruška pouť ', 'od 23.5 až 25.5 od 9 do 17 hod.', '2025-05-23'),
(25, 'Česká Skalice 450 let města', 'od 10 do 17 hod.', '2025-05-31'),
(26, 'Páni z Kolína ', 'Poděbrady od 13 do 18 hod.', '2025-05-31'),
(27, 'Chotěboř 760 let města', 'Chotěboř', '2025-06-13'),
(28, 'Křemešnická pouť', 'Křemešník', '2025-06-14'),
(29, 'Svatojánský jarmark', 'Žďár na Metují', '2025-06-21'),
(30, 'Farmářské trhy na zámku Hrádek u Nechanic', 'Zámku Hrádek u Nechanic', '2025-06-29'),
(31, 'Telč jarmark', 'Telč', '2025-07-05'),
(32, 'Karmelská pouť ', 'Oslavany', '2025-07-20'),
(33, 'Nordic Walking', 'Karlova Studánka', '2025-07-26'),
(34, 'Porcinukle ', 'Opočno', '2025-08-02'),
(35, 'Svatovavřinecký jarmark', 'Náchod', '2025-08-09'),
(36, 'Pouť na kostelíčku', 'Nové město na Moravě', '2025-08-17'),
(37, 'Hrado zámecké slavnosti', 'Hrádek u Nechanic', '2025-08-23'),
(38, 'Slavnosti hořických trubiček 2025', 'Hořice', '2025-08-30'),
(39, '', '', '0000-00-00'),
(40, 'Velikonoční jarmark', 'Brno', '2026-04-05'),
(41, 'Jarní trhy', 'Praha', '2026-04-18'),
(42, 'Čarodějnický slet', 'Olomouc', '2026-04-30'),
(43, 'Májové slavnosti', 'Plzeň', '2026-05-01'),
(44, 'Květinový den', 'Kroměříž', '2026-05-15'),
(45, 'Keramické trhy', 'Beroun', '2026-05-23'),
(46, 'Dětský den v zoo', 'Dvůr Králové', '2026-06-01'),
(47, 'Městské slavnosti', 'Hradec Králové', '2026-06-12'),
(48, 'Letní slunovrat', 'Český Krumlov', '2026-06-21'),
(49, 'Farmářské trhy', 'Třeboň', '2026-06-27');

-- --------------------------------------------------------

--
-- Struktura tabulky `Newsletter`
--

DROP TABLE IF EXISTS `Newsletter`;
CREATE TABLE `Newsletter` (
  `id` int(11) NOT NULL,
  `email` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Vypisuji data pro tabulku `Newsletter`
--

INSERT INTO `Newsletter` (`id`, `email`) VALUES
(1, 'info@drackov.cz');

-- --------------------------------------------------------

--
-- Struktura tabulky `Printers`
--

DROP TABLE IF EXISTS `Printers`;
CREATE TABLE `Printers` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `model` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Vypisuji data pro tabulku `Printers`
--

INSERT INTO `Printers` (`id`, `name`, `model`, `created_at`) VALUES
(1, 'Bambus', 'BambuLab X1C', '2025-05-02 18:09:57'),
(2, 'YoYo', 'BambuLab X1C', '2025-05-02 18:09:57'),
(3, 'Clarissa', 'BambuLab X1C', '2025-05-02 18:10:23'),
(4, 'AMS 1', 'BambuLab AMS', '2025-05-14 11:18:11'),
(5, 'AMS 2', 'BambuLab AMS', '2025-05-14 11:18:11'),
(6, 'AMS 3', 'BambuLab AMS', '2025-05-14 11:18:33'),
(7, 'AMS 4', 'BambuLab AMS', '2025-05-14 11:19:57');

-- --------------------------------------------------------

--
-- Struktura tabulky `Printer_service`
--

DROP TABLE IF EXISTS `Printer_service`;
CREATE TABLE `Printer_service` (
  `id` int(11) NOT NULL,
  `printer_id` int(11) NOT NULL,
  `repair_description` text NOT NULL,
  `service_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `technician` varchar(100) NOT NULL,
  `Price` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Vypisuji data pro tabulku `Printer_service`
--

INSERT INTO `Printer_service` (`id`, `printer_id`, `repair_description`, `service_date`, `technician`, `Price`) VALUES
(7, 3, 'Lead screws', '2025-05-03 14:28:04', 'Ondrej Pokorný', 0),
(9, 1, 'Ucpaná tryska duhový dětský filament', '2025-05-05 09:57:24', 'Dita Jursová Pokorná', 0),
(14, 5, 'Výměna čtvrté spodní hadičky', '2025-05-14 11:38:36', 'Dita Jursová Pokorná', 0),
(13, 3, 'Poškozená trubička horní', '2025-05-14 11:37:45', 'Dita Jursová Pokorná', 0),
(20, 1, 'Vyčištění jehli, nerovný filament nalezen na konci, nejspíše příčina', '2025-06-15 11:07:06', 'Barbora  Pokorná', 0),
(21, 1, '14.6. vyměněna jehla ', '2025-06-15 11:08:30', 'Barbora  Pokorná', 200),
(22, 1, '14.6. vyměněna jehla ', '2025-06-21 15:42:03', ' ', 200);

-- --------------------------------------------------------

DROP TABLE IF EXISTS `ProductImg`;
CREATE TABLE `ProductImg` (
  `Id` int(100) NOT NULL,
  `Product` varchar(48) NOT NULL,
  `Img` varchar(48) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_czech_ci;

--
-- Vypisuji data pro tabulku `ProductImg`
--

INSERT INTO `ProductImg` (`Id`, `Product`, `Img`) VALUES
(27, 'Nami', '2.jpg'),
(28, 'Nami', '4.jpg'),
(31, 'Nemo', 'bf985c49-607c-4898-be20-b6663706b86d.jpg'),
(32, 'Sam', 'ab4ab8ae-f0e5-4421-ab89-bf5f43a60c04.jpg'),
(33, 'Sam', '1aca6a0f-bc2b-4a27-9c36-fc97511b508e.jpg'),
(34, 'Sam', '8517b42a-6301-4319-a53f-6b2e8e7c072f.jpg'),
(35, 'Bea', '08944ab9-8520-47d0-8a60-90675c1bf8f2.jpg'),
(36, 'Bea', 'd0f4cfcc-dbd3-418d-aa4b-40b3156971b4.jpg'),
(37, 'Bella', '0d5430a8-3578-4076-8f47-03cb2adb59b2.jpg'),
(38, 'Atlas', '8b834ab6-b909-4c5f-acbc-939796869ce3.jpg'),
(39, 'Atlas', '1b1759c5-f043-4b74-9e42-2baf8fb32bca.jpg'),
(40, 'Enno', '45be0373-4892-49b8-95f3-a81a0a9100c5.jpg'),
(41, 'Enno', '7a6af1b1-4459-4184-ab8a-4feba3e7712d.jpg'),
(46, 'Vulcan', '00f5ff8e-cb3e-4a06-ac08-ee480a786e6a.jpg'),
(47, 'Vulcan', '156fbeeb-fcac-4403-a7b4-c9d16b827d55.jpg'),
(52, 'Zed', 'c16ef0f8-d6ae-425f-83ad-0aa08cb3c641.jpg'),
(53, 'Zed', '67f46263-5214-46f4-8fe9-2140f01c084f.jpg'),
(57, 'Hal', '0440b25b-1893-480f-a618-c65cacc05978.jpg'),
(58, 'Hal', 'cb37fd0d-559f-4784-bea1-d1d781c202d7.jpg'),
(171, 'Gekko', 'd477c4a5-221e-4347-aa84-f436362b456c (1).jpg'),
(170, 'Gekko', '539a413f-a610-4279-acce-ba49a6e1e969.jpg'),
(169, 'Gekko', '27e6e02f-8b31-43ee-b146-1b0cf371b3e4.jpg'),
(139, 'Leo', '76ceebf2-ae5e-4c21-8604-ed59ab71536b.jpg'),
(138, 'Leo', '8d360b57-65e3-4f55-ab54-468df808a5c3.jpg'),
(137, 'Leo', '0d06a77a-3560-4de6-90b8-be9c0786fd7c.jpg'),
(141, 'Ash', 'c8d1fa71-9e3d-48e0-babd-1dcce072cecb.jpg'),
(140, 'Ash', '5654eb4b-1b25-41db-afcc-29bd48585a38.jpg'),
(136, 'Nox', 'e59834e7-f4e9-46f5-b504-578a82b5cec9.jpg'),
(135, 'Nox', '690fca8b-75a1-4be3-82f4-e064e8ca7834.jpg'),
(174, 'Figi', '9a1b4329-4c23-4875-8b07-b738502d5800.jpg'),
(153, 'Kai', '8a81a327-68f7-4d8b-8e3b-b0f7567eb3ed.jpg'),
(152, 'Kai', 'a1cfd19a-0a0a-45d8-8013-8cf72d90312f.jpg'),
(151, 'Kai', '9b9eb2de-3d00-495f-bc44-958de685656b.jpg'),
(130, 'Theo', 'a24915ad-1f82-4d97-b84e-f58b506ee40e.jpg'),
(129, 'Theo', '08990f65-c464-4fdd-a764-d57b9faf80f4.jpg'),
(90, 'Klíčenka velká', ''),
(134, 'Ori', 'bc54c701-f6fd-4862-b027-80277f9a699c.jpg'),
(142, 'Zal', '48047cf9-4b75-44b1-aa29-79443bf72d93.jpg'),
(120, 'Klíčenka malá', '95795edd-0690-4e7c-ae69-7cb55b68b423.jpg'),
(173, 'Bax', 'e48e0b64-18c4-447e-8f26-19fa7abad00c.jpg'),
(172, 'Bax', 'ccd360a6-9c70-4b3a-9793-9872a3f81d0a.jpg'),
(102, 'Volt', '83f3acbd-bac7-4a99-82d6-d5dff4beb27c.jpg'),
(103, 'Volt', '60be897e-77fb-40dc-9c94-a5ccf82e0695.jpg'),
(104, 'Volt', '2a932552-9381-44b8-bb01-6704e1a59e30.jpg'),
(105, 'Ryu', '919dcce2-62c9-4c95-a3d8-69c254a52b3a.jpg'),
(106, 'Dračí vejce svítící', 'b7f4a209-6407-4ecb-b16f-bcc95939b3d8.jpg'),
(111, 'Forest', '9341c1e6-4a9e-4303-9872-78035e86e297.jpg'),
(109, 'Zeus', '7ed1b46b-d8f6-4dbf-a994-15f7a8f539f3.jpg'),
(110, 'Zeus', 'e8220966-7c72-4b33-a7cc-f97c63435c23.jpg'),
(249, 'Dračí překvapení', '36.jpg'),
(248, 'Dračí překvapení', '35.jpg'),
(247, 'Dračí překvapení', '34.jpg'),
(246, 'Dračí překvapení', '33.jpg'),
(245, 'Dračí překvapení', '32.jpg'),
(244, 'Dračí překvapení', '31.jpg'),
(118, 'Dračí vejce', '59a377a1-6986-4245-8347-9c04eff706fb.jpg'),
(119, 'Dračí vejce', '13b58a84-01d8-4fd6-b00b-67a3bac7bd94.jpg'),
(121, 'Klíčenka malá', '42c55067-ae9b-47e8-97c9-ab0affdb85df.jpg'),
(122, 'Klíčenka malá', '85fc2cc4-85a9-4c01-a0de-a3881141cee1.jpg'),
(123, 'Klíčenka malá', 'f413d615-28e7-449f-a00d-26956d2d2039.jpg'),
(162, 'Lux', 'd477c4a5-221e-4347-aa84-f436362b456c (1).jpg'),
(161, 'Lux', '539a413f-a610-4279-acce-ba49a6e1e969.jpg'),
(160, 'Lux', '27e6e02f-8b31-43ee-b146-1b0cf371b3e4.jpg'),
(143, 'Dračí vejce mega', '90d9ab69-2e13-4736-b2d3-91f1eea6526c.jpg'),
(147, 'Max', '7404d5ff-c367-48d7-9c67-034c9d08daff.jpg'),
(146, 'Max', 'ab3c5229-bd96-4201-a1a8-1f1e287dbeb1.jpg'),
(204, 'Nux', '059ea224-683a-451e-a0f8-bd4b23b412be.jpg'),
(199, 'Neo', '10a76633-1cc6-451f-9139-99212e555241.jpg'),
(198, 'Neo', '3c4b1f67-9def-4a56-85ee-c969a912184a.jpg'),
(177, 'Venom', 'bf218596-230c-43d7-91d7-5ba92ac7ff3c.jpg'),
(175, 'Figi', '54b5415f-9133-4c67-806e-e6631bf84bc5.jpg'),
(176, 'Figi', '7c047583-58f3-4334-b259-588c5b9f7f33.jpg'),
(231, 'Dračí překvapení mega', '777.jpg'),
(230, 'Dračí překvapení mega', '712.jpg'),
(229, 'Dračí překvapení mega', '711.jpg'),
(228, 'Dračí překvapení mega', '710.jpg'),
(227, 'Dračí překvapení mega', '709.jpg'),
(188, 'Vox', '108af333-3c5f-4c33-bef1-8176692eb63e.jpg'),
(189, 'Kelvin', '94ec40bb0-f830-4af5-b068-649d841f911e.jpg'),
(190, 'Kelvin', '9f868bcf-27db-4d28-a132-f438b7f0f9b6.jpg'),
(191, 'Kelvin', 'ffa9518e-9b52-47ac-8a1e-8fae0f4d63a7.jpg'),
(192, 'Kelvin', '63269755-cb72-468b-82cf-6b3ecfcc6065.jpg'),
(193, 'Kelvin', 'cd4e7432-eb2d-40c4-9e42-029df7d230cf.jpg'),
(194, 'Kelvin', 'eae212fe-97a1-4cff-8ff4-204113890eea.jpg'),
(195, 'Kelvin', '68dbf997-7324-4d3e-82c7-5dc67c5c7730.jpg'),
(196, 'Kelvin', '5ce2774c-0cb1-4b6f-aadd-46d844b2107b.jpg'),
(197, 'Kelvin', '9e647277-fa03-457f-99ef-edf22c1b0df1.jpg'),
(200, 'Neo', '218bfefb-32d0-4428-96c6-a0c0c1228a04.jpg'),
(201, 'Neo', '379f401e-bf09-41ab-8674-bc2222bf30a4.jpg'),
(202, 'Neo', '5415f991-c135-457c-973b-b1cf96ddf418.jpg'),
(203, 'Neo', 'be386916-97d3-4258-b3f5-9ddd60e41af8.jpg'),
(205, 'Nux', '85bb3c73-ea69-407a-9a98-cfd184f70f08.jpg'),
(206, 'Nux', 'e170822a-eed0-4545-bfa2-ae29d4f1abe1.jpg'),
(207, 'Nux', '626ae853-8870-4295-a450-10cb0ac64928.jpg'),
(226, 'Dračí překvapení mega', '708.jpg'),
(250, 'Zephyr', '0c50370f-f853-4567-987e-c72383e75203.jpg');

-- --------------------------------------------------------

--
-- Struktura tabulky `Products`
--
DROP TABLE IF EXISTS `Products`;
CREATE TABLE `Products` (
  `ID` int(11) NOT NULL,
  `Name` varchar(48) CHARACTER SET latin2 COLLATE latin2_czech_cs NOT NULL,
  `Price` int(11) NOT NULL,
  `Cathegory` varchar(48) NOT NULL,
  `Color` varchar(48) CHARACTER SET latin2 COLLATE latin2_czech_cs NOT NULL,
  `Size` float NOT NULL,
  `Weight` float NOT NULL,
  `Time Cost` float NOT NULL,
  `Material Cost` float NOT NULL,
  `Production cost` float NOT NULL,
  `Available` int(11) DEFAULT NULL,
  `Sold` int(11) DEFAULT NULL,
  `Img` varchar(48) CHARACTER SET latin2 COLLATE latin2_czech_cs NOT NULL,
  `ImgSecondary` varchar(48) NOT NULL,
  `Description` text CHARACTER SET latin2 COLLATE latin2_czech_cs NOT NULL,
  `Active` int(1) DEFAULT 1
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_czech_ci;

--
-- Vypisuji data pro tabulku `Products`
--

INSERT INTO `Products` (`ID`, `Name`, `Price`, `Cathegory`, `Color`, `Size`, `Weight`, `Time Cost`, `Material Cost`, `Production cost`, `Available`, `Sold`, `Img`, `ImgSecondary`, `Description`, `Active`) VALUES
(1818, 'Atlas', 290, 'Baby draci', 'Měděná', 20, 46.25, 3.5, 45, 115, 23, 76, '3298e69f-ceee-4b50-9f90-931b5871dcd0.jpg', '9d18a3e9-1fcc-4525-8209-96662ef9ca31.jpg', 'Drak lesního typu hnědé barvy ve střední velikosti.\r\n<br><br>\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(1828, 'Dračí vejce', 250, 'Vejce', 'Různé', 9, 80, 2.5, 60, 110, 18, 134, '5305cceb-3091-4388-90f5-bcbe8ab586b3.jpg', '91c944ac-8900-4615-a141-e7bdaa966a37.jpg', 'Dekorační dračí vejce do kterého se dají schovat nejen naši draci.\r\n&lt;br&gt;&lt;br&gt;\r\nVejce je vybavené mechanismem, díky kterému se dá jednoduše otevřít i zavřít.\r\n&lt;br&gt;&lt;br&gt;\r\nDo dračího vejce se spolehlivě vejde drak kategorie mini.', 1),
(2345, 'Nox', 390, 'Baby draci', 'Černá', 24, 65, 4.5, 85, 145, 15, 102, 'ad9f9f82-ed49-4f22-ac05-e2537b154b46.jpg', '0618ab15-d9b7-4075-a43d-78ed7def1842.jpg', 'Drak pavučinového typu s pohyblivými křídly černé barvy ve střední velikosti.\r\n<br><br>\r\nNox má flexibilní křídla, která se dají rozevírat a zase skládat. Hlavně díky nim je jedním z našich nejoblíbenějších draků.\r\n<br><br>\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.\r\n', 1),
(2387, 'Klíčenka velká', 190, 'Klíčenky', 'Modro-fialová', 10, 10, 1.5, 15, 55, 0, 14, 'IMG_1029.jpeg', 'IMG_1029.jpeg', 'Klíčenka velká', 0),
(2718, 'Theo', 190, 'Mini draci', 'Měděná', 14, 21, 2, 25, 60, 28, 215, '9ee6056b-af9f-4af9-9592-ce99429beeb0.jpg', 'ea97d5da-66f4-474d-8b4b-26f6527f39b7.jpg', 'Drak krystalového typu měděné barvy ve velikosti mini.\r\n<br><br>\r\nTheo je nejmenší z našich draků, díky čemuž se řadí také mezi nejroztomilejší draky v naší nabídce.\r\n<br><br>\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(2903, 'Leo', 390, 'Baby draci', 'Modro-černá', 19, 93, 5, 70, 155, 22, 188, '25433d65-8995-4711-b19a-c9d6aca36d8a.jpg', 'ae8be9e1-d74b-4b09-8fd2-eb85b9e1986a.jpg', 'Drak vlčího typu s pohyblivými křídly modro-černé barvy ve střední velikosti.\r\n<br><br>\r\nLeo má flexibilní křídla, která se dají rozevírat a zase skládat. Hlavně díky nim je jedním z našich nejoblíbenějších draků.\r\n<br><br>\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(3079, 'Zal', 490, 'Dospělí draci', 'Modro-fialová', 32, 90, 7, 110, 215, 12, 156, '9cb6682c-1cc3-4531-8864-8aa684c671ef.jpg', 'c84becf0-08d2-400c-b5a9-b96f6f812b56.jpg', 'Drak krystalového typu s pohyblivými křídly modro-fialové barvy ve velikosti dospělého draka.\r\n&lt;br&gt;&lt;br&gt;\r\nZal má flexibilní křídla, která se dají rozevírat a zase skládat.\r\n&lt;br&gt;&lt;br&gt;\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(3091, 'Sam', 330, 'Baby draci', 'Modro-černá', 20, 51, 4, 55, 120, 35, 98, '4e872cd7-51d5-4b45-b7ec-f732a5100346.jpg', 'b98cfb65-1ca9-4499-bb8f-b14ca6993e01.jpg', 'Drak kamenného typu modro-černé barvy ve střední velikosti.\r\n<br><br>\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(3138, 'Lux', 250, 'Mini draci', 'Zelená (svítící)', 14, 21, 2.5, 40, 85, 42, 412, '3.png', '396dccff-cf51-4fce-a06d-1e8190e09f69.jpg', 'Drak krystalového typu zelené svítící barvy ve velikosti mini. Svítí ve tmě!\r\n<br><br>\r\nZa tmy stačí draka krátce nasvítit například pod pokojovou lampičkou, a drak se ve tmě rozzáří!\r\n<br><br>\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(3309, 'Bella', 290, 'Baby draci', 'Růžová', 20, 46, 3.5, 50, 110, 25, 112, '99c82d3e-1657-494b-8685-2753b6fc3dad.jpg', '43411011-7a22-4d96-a1a3-c511b46f114c.jpg', 'Drak kamenného typu růžové barvy ve střední velikosti.\r\n<br><br>\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(3344, 'Nami', 390, 'Baby draci', 'Růžovo-černá', 20, 48.8, 5, 65, 140, 19, 145, '1.jpg', '3.jpg', 'Drak vodního typu s pohyblivými křídly růžovo-černé barvy ve střední velikosti.\r\n<br><br>\r\nNami má flexibilní křídla, která se dají rozevírat a zase skládat. Hlavně díky nim je jedním z našich nejoblíbenějších draků.\r\n<br><br>\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(3683, 'Bax', 250, 'Mini draci', 'Zelená (svítící)', 14, 21, 2.5, 45, 90, 51, 389, 'bhgcj.png', '5f3836df-b128-40e1-bf8b-65e48a807376.jpg', 'Drak krystalového typu zelené svítící barvy ve velikosti mini. Svítí ve tmě!\r\n&lt;br&gt;&lt;br&gt;\r\nZa tmy stačí draka krátce nasvítit například pod pokojovou lampičkou, a drak se ve tmě rozzáří!\r\n&lt;br&gt;&lt;br&gt;\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(3870, 'Kai', 390, 'Baby draci', 'Duhová', 19, 83, 6, 85, 155, 27, 276, 'cc6be96d-b696-462d-86ce-3ac64e779b95.jpg', '176f6e86-aa6e-4738-87d7-f49da2cc07ed.jpg', 'Drak vlčího typu s pohyblivými křídly duhové barvy ve střední velikosti.\r\n<br><br>\r\nKai má flexibilní křídla, která se dají rozevírat a zase skládat. Hlavně díky nim je jedním z našich nejoblíbenějších draků.\r\n<br><br>\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(3996, 'Dračí vejce svítící', 290, 'Vejce', 'Zelená (svítící)', 9, 80, 3.5, 75, 135, 14, 92, '06f02c15-b267-49dd-8030-43aef0a0a294.png', '89489d23-e01f-421d-9604-67084cb46f53.jpg', 'SVÍTÍCÍ dračí vejce do kterého se dají schovat nejen naši draci.\r\n&lt;br&gt;&lt;br&gt;\r\nVejce je vybavené mechanismem, díky kterému se dá spolehlivě otevřít i zavřít.\r\n&lt;br&gt;&lt;br&gt;\r\nDo  svítícího dračího vejce se vejdou draci kategorie mini.', 1),
(4386, 'Ori', 190, 'Mini draci', 'Fialová', 14, 21, 1.5, 20, 55, 31, 167, '4ac0ae9e-3ac0-49ae-b750-e22015efbe58.jpg', '6e4b082b-c45a-439a-be83-d5e33704140c.jpg', 'Drak krystalového typu fialové barvy ve velikosti mini.\r\n&lt;br&gt;&lt;br&gt;\r\nOri je nejmenší z našich draků, díky čemuž se řadí také mezi nejroztomilejší draky v naší nabídce.\r\n&lt;br&gt;&lt;br&gt;\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(4600, 'Bea', 290, 'Baby draci', 'Oranžová', 20, 51.5, 4, 60, 110, 11, 63, '81def443-e589-4bd5-a523-e03dd237eed3.jpg', '723e2247-06be-4e04-bbc9-7abe5535f90b.jpg', 'Drak kamenného typu oranžové barvy ve střední velikosti.\r\n<br><br>\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(5454, 'Enno', 390, 'Baby draci', 'Zeleno-černá', 20, 48.8, 5, 65, 130, 21, 134, '83882164-eded-4759-9f33-36f89d2bcae8.jpg', '1c0fde50-6bf4-4c44-a388-f704f60db739.jpg', 'Drak vodního typu s pohyblivými křídly zeleno-černé barvy ve střední velikosti.\r\n<br><br>\r\nEnno má flexibilní křídla, která se dají rozevírat a zase skládat. Hlavně díky nim je jedním z našich nejoblíbenějších draků.\r\n<br><br>\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(5805, 'Vulcan', 490, 'Dospělí draci', 'Ohnivá', 32, 90, 7.5, 105, 195, 16, 88, '3777ba54-b593-4717-a8a1-28cc4c627bbc.jpg', 'b9ecc4ba-cf59-44d9-a6df-0ce5a9ac5f43.jpg', 'Drak ohnivého typu s pohyblivými křídly ohnivé barvy ve velikosti dospělého draka.\r\n&lt;br&gt;&lt;br&gt;\r\nVulcan má flexibilní křídla a pohyblivý, roztrojený ocas.\r\n&lt;br&gt;&lt;br&gt;\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(5839, 'Hal', 330, 'Baby draci', 'Modro-zelená', 16, 38, 4, 55, 120, 28, 76, '7d49cfae-9bb4-4e14-9eda-3cc173362dcc.jpg', '3f4b3c2c-63f4-4182-9b6b-62e8ac3e1e39.jpg', 'Drak vodního typu s pohyblivými křídly modro-zelené barvy ve střední velikosti.\r\n<br><br>\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(6481, 'Gekko', 450, 'Baby draci', 'Zelená (svítící)', 20, 46, 6, 90, 175, 19, 198, '3.png', '396dccff-cf51-4fce-a06d-1e8190e09f69.jpg', 'Drak krystalového typu zelené svítící barvy ve střední velikosti. Svítí ve tmě!\r\n<br><br>\r\nZa tmy stačí draka krátce nasvítit například pod pokojovou lampičkou, a drak se ve tmě rozzáří!\r\n<br><br>\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(7502, 'Forest', 490, 'Dospělí draci', 'Zeleno-černá', 32, 90, 8, 120, 205, 0, 12, '3ad04e9e-3d40-4f23-b963-c6db7ea88989.jpg', '1da7ab14-ef49-45d0-8871-92c374da6bba.jpg', 'Drak lesního typu s pohyblivými křídly zeleno-černé barvy v maximální velikosti.\r\n<br><br>\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 0),
(7536, 'Ryu', 490, 'Dospělí draci', 'Modro-fialovo-zelená', 32, 90, 7.5, 115, 225, 14, 89, '059c6b9c-297c-4fb9-8991-ee9fdb6c2cda.jpg', '928eef84-a9d2-4463-89ba-42536193467d.jpg', 'Drak kamenného typu s pohyblivými křídly benzinové barvy ve velikosti dospělého draka.\r\n&lt;br&gt;&lt;br&gt;\r\nRyu má flexibilní křídla, která se dají rozevírat a zase skládat.\r\n&lt;br&gt;&lt;br&gt;\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(7569, 'Ash', 390, 'Baby draci', 'Bílá', 24, 65, 5, 75, 150, 26, 71, 'defba1b1-0a37-4c20-bbf2-4bc4f235bad3.jpg', '46389b5e-0550-4e84-8b94-09ed2bf777b3.jpg', 'Drak pavučinového typu s pohyblivými křídly bílé barvy ve střední velikosti.\r\n<br><br>\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(7833, 'Nemo', 330, 'Baby draci', 'Oranžová', 20, 51, 4, 60, 130, 20, 82, 'be1d74ba-9696-459d-b15f-d39bb42baa8a.jpg', '4663eec7-f8a4-492b-b4db-fbc1357cde97.jpg', 'Drak kamenného typu s pohyblivými křídly oranžovo-černé barvy ve střední velikosti.\r\n<br><br>\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(8135, 'Klíčenka malá', 150, 'Klíčenky', 'Různé', 7, 30, 1, 15, 40, 112, 745, '4804144e-bfe4-4d26-a7f1-5be31b2d0817.jpg', '360019cf-edd6-4ea1-8c10-d1d3df4a91dc.jpg', 'Mini klíčenka duhové, nebo modro-fialové barvy.\r\n&lt;br&gt;&lt;br&gt;\r\nKlíčenka je zajímavou pohyblivou dekorací, a dá se připnout například na klíče, nebo batoh.\r\n&lt;br&gt;&lt;br&gt;\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(8945, 'Zed', 490, 'Dospělí draci', 'Modro-zelená', 32, 90, 7, 110, 215, 18, 176, '0397dd23-55e3-4045-8928-3db4a8432cda.jpg', '2b8ff148-23a3-4938-9f1e-4f405b12c9da.jpg', 'Drak krystalového typu s pohyblivými křídly modro-zelené barvy ve velikosti dospělého draka.\r\n&lt;br&gt;&lt;br&gt;\r\nZed má flexibilní křídla, která se dají rozevírat a zase skládat. Hlavně díky nim je jedním z našich nejoblíbenějších draků.\r\n&lt;br&gt;&lt;br&gt;\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(9115, 'Volt', 350, 'Baby draci', 'Modro-fialová', 20, 48.8, 4.5, 65, 140, 29, 158, '03c57eb7-3d16-4206-a052-c96c0b5bab46.jpg', '51509f95-bc5d-4dc6-9465-2af0ac7e0a08.jpg', 'Drak bleskového typu s pohyblivými křídly benzinové barvy ve střední velikosti.\r\n&lt;br&gt;&lt;br&gt;\r\nVolt má flexibilní křídla, která se dají rozkládat a skládat.\r\n&lt;br&gt;&lt;br&gt;\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(9369, 'Figi', 350, 'Baby draci', 'Červeno-zlatá', 21, 66, 4.5, 60, 135, 24, 73, '24619416-2baa-462e-95b6-8f862121575a.jpg', '2799ee81-a3b7-4ee3-bede-11172b02b599.jpg', 'Drak velikonočního typu červeno-zlaté barvy ve střední velikosti.\r\n<br><br>\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(7499, 'Max', 1890, 'Dospělí draci', 'Modro-fialovo-zelená', 60, 363, 24, 350, 750, 4, 32, 'a89740c0-34a6-47e0-9590-24e801bad614.jpg', 'a5f355a9-e512-45ac-8277-e56ac72cfa2e.jpg', 'Drak krystalového typu s pohyblivými křídly benzinové barvy MAXimální velikosti.\r\n&lt;br&gt;&lt;br&gt;\r\nMax je NEJVĚTŠÍ  drak, kterého nabízíme a má flexibilní křídla, která se dají rozevírat a zase skládat.\r\n&lt;br&gt;&lt;br&gt;\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(1522, 'Zeus', 490, 'Dospělí draci', 'Zlatá', 32, 90, 7, 105, 205, 15, 112, '8995b2f7-ee28-42a8-b1e5-d4edb03e25a2.jpg', '2c5360d1-a6ba-45d3-9c3c-0163727b05a8.jpg', 'Drak kamenného typu s pohyblivými křídly Zlaté barvy ve velikosti dospělého draka.\r\n&lt;br&gt;&lt;br&gt;\r\nZeus má flexibilní křídla, která se dají rozevírat a zase skládat.\r\n&lt;br&gt;&lt;br&gt;\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(6900, 'Dračí překvapení', 350, 'Mystery', 'Různé', 11, 65, 4.5, 65, 140, 85, 842, '5.png', '13.jpg', 'Balení obsahuje mini Dračí vejce a jednoho dráčka z kolekce Dračí překvapení.\r\n&lt;br&gt;&lt;br&gt;\r\nTypy draků jsou podle čísel: 1) duhový, 2) vodní z prázdnoty, 3) krystalový, 4) zlatá medúza, 5) fialový mimozemský, 6) lesní modrý, 7) květinový.\r\n&lt;br&gt;&lt;br&gt;\r\nV případě, že se nechcete nechat překvapit, a nutně potřebujete specifického dráčka, napište jeho číslo do poznámky v objednávce, a my Vám zašleme přímo jeho!\r\n&lt;br&gt;&lt;br&gt;\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(7819, 'Dračí vejce mega', 350, 'Vejce', 'Různé', 9, 90, 5.5, 85, 170, 17, 78, '064ae634-161c-4065-8deb-9b263e5018e7.jpg', 'bf9f3977-4f53-4dcd-936f-363f42cfd0ae.jpg', 'Dekorační dračí vejce do kterého se dají schovat nejen naši draci.\r\n&lt;br&gt;&lt;br&gt;\r\nVejce je vybavené mechanismem, díky kterému se dá spolehlivě otevřít i zavřít.\r\n&lt;br&gt;&lt;br&gt;\r\nDo MEGA dračího vejce se vejde drak kategorie baby a menší.', 1),
(5224, '1', 390, 'Baby draci', 'Černá', 21, 50, 4, 55, 130, -2, 125, 'Obrázek produktu připravujeme.jpg', 'Obrázek produktu připravujeme.jpg', '', 0),
(9793, 'Nux', 250, 'Mini draci', 'Fialová', 14, 45, 2, 45, 85, 42, 156, 'ff6cf159-4bbc-4cea-81e5-91a1005988b1.png', '99e8e334-f175-40ed-88a0-22bc37bc39d0.png', 'Drak NA MAGNET kamenného typu ve velikosti mini.\r\n&lt;br&gt;&lt;br&gt;\r\nDraka můžete umístit například na ledničku nebo jiný magnetický povrch jako vkusný doplněk!\r\n&lt;br&gt;&lt;br&gt;\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(3332, 'Neo', 370, 'Baby draci', 'Zeleno červená', 20, 100, 4, 65, 140, 28, 62, '1914529c-977d-4eaf-90b7-82c7838b7629.png', 'FUNGUJE NA MAGNET.png', 'Drak NA MAGNET kamenného typu ve střední velikosti.\r\n&lt;br&gt;&lt;br&gt;\r\nDraka můžete umístit například na ledničku nebo jiný magnetický povrch jako vkusný doplněk!\r\n&lt;br&gt;&lt;br&gt;\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(5446, 'Venom', 490, 'Dospělí draci', 'Fialovo černá', 31, 90, 7, 110, 215, 12, 45, '771af11a-52df-4f0e-ab7e-53658095b857.jpg', 'ab50cc6f-1c38-4fc3-a7db-a3f0114a49a6.jpg', 'Drak se štířím ocasem fialovo-černo-modré barvy ve velikosti dospělého draka.\r\n&lt;br&gt;&lt;br&gt;\r\nVenom má klouby, které lze spojit tak, aby připomínaly štíří ocas.\r\n&lt;br&gt;&lt;br&gt;\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(9109, '2', 390, 'Baby draci', 'Bílá', 21, 50, 4, 55, 130, 8, 31, 'IMG_1029.jpeg', 'IMG_1029.jpeg', '', 0),
(2259, 'Kelvin', 450, 'Baby draci', 'Šedo-oranžová', 18, 40, 5.5, 80, 160, 14, 15, 'f4b61d61-83ee-4888-b064-d0f15b484b9b.png', '84cf01b2-fcd6-4bcb-83b0-df050b187170.jpg', 'Drak MĚNÍCÍ BARVU PODLE TEPLOTY bleskového typu s pohyblivými křídly ve střední velikosti. V teple má oranžovou až nažloutlou barvu, v chladu má šedou barvu.\r\n&lt;br&gt;&lt;br&gt;\r\nKelvin má flexibilní křídla, která se dají rozkládat a skládat.\r\n&lt;br&gt;&lt;br&gt;\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(4528, 'Vox', 590, 'Dospělí draci', 'Zelená svítící', 50, 45, 8, 130, 240, 18, 34, 'dcc68d09-d978-479d-8de6-d6fa8f1bf94d.png', '1d306b52-6086-45e9-8018-014c85498efc.jpg', 'Drak krystalového typu zelené svítící barvy ve velikosti dospělého draka. Svítí ve tmě!\r\n&lt;br&gt;&lt;br&gt;\r\nZa tmy stačí draka krátce nasvítit například pod pokojovou lampičkou, a drak se ve tmě rozzáří!\r\n&lt;br&gt;&lt;br&gt;\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(1465, 'Zephyr', 990, 'Mega draci', 'Fialovo-zlato černá', 70, 186, 15, 220, 425, 6, 8, '61ba895e-62e8-4446-8c5e-46befd9e296d.jpg', 'ffb23c70-3317-4ccb-bbff-a63bc69bd43f.jpg', 'Drak vlčího typu s pohyblivými křídly v MEGA velikosti.\r\n&lt;br&gt;&lt;br&gt;\r\nZephyr má flexibilní křídla, která se dají vytahovat a rozevírat.\r\n&lt;br&gt;&lt;br&gt;\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1),
(4332, 'Dračí překvapení mega', 550, 'Mystery', 'Různé', 15, 170, 7, 110, 220, 45, 58, 'MEGA prekvapeni.png', '0fc5b250-fb1b-442a-98e6-eef0394b792a.jpg', 'Balení obsahuje Dračí vejce a jednoho dráčka s křídly z kolekce Dračí překvapení MEGA.\r\n&lt;br&gt;&lt;br&gt;\r\nTypy draků jsou podle čísel: 1) modro-zlatý, 2) duhový, 3) zlatý, 4) bílo-černý, 5) zeleno-modrý, 6) fialový.\r\n&lt;br&gt;&lt;br&gt;\r\nV případě, že se nechcete nechat překvapit, a nutně potřebujete specifického dráčka, napište jeho číslo do poznámky v objednávce, a my Vám zašleme přímo jeho!\r\n&lt;br&gt;&lt;br&gt;\r\nVšichni naši draci jsou flexi, což znamená, že mají pohyblivé obratle, díky kterým s nimi lze lépe zacházet.', 1);

-- --------------------------------------------------------

--
-- Struktura tabulky `ProductVariants`
--
DROP TABLE IF EXISTS `ProductVariants`;
CREATE TABLE `ProductVariants` (
  `Id` int(11) NOT NULL,
  `ProductName` varchar(48) NOT NULL,
  `Variant` varchar(48) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_czech_ci;

--
-- Vypisuji data pro tabulku `ProductVariants`
--

INSERT INTO `ProductVariants` (`Id`, `ProductName`, `Variant`) VALUES
(1, 'Dračí vejce', 'Zlaté'),
(2, 'Dračí vejce', 'Modro-fialové'),
(3, 'Klíčenka malá', 'Duhová'),
(4, 'Klíčenka malá', 'Modro-fialová'),
(5, 'Kelvin', 'Červeno-bílá'),
(6, 'Kelvin', 'Šedo-červeno-žlutá'),
(7, 'Neo', 'Fialovo-černo-modrý'),
(8, 'Neo', 'Červeno-zelený'),
(9, 'Nux', 'Zeleno-modrý'),
(10, 'Nux', 'Červeno-modro-zelený');

-- --------------------------------------------------------

--
-- Struktura tabulky `Transactions`
--

DROP TABLE IF EXISTS `Transactions`;
CREATE TABLE `Transactions` (
  `ID` int(11) NOT NULL,
  `Date` timestamp NOT NULL DEFAULT current_timestamp(),
  `Product` varchar(48) NOT NULL,
  `Price` int(11) NOT NULL,
  `Quantity` int(11) NOT NULL,
  `Place` varchar(48) NOT NULL DEFAULT 'Nezaznamenáno',
  `OrderId` int(11) DEFAULT NULL,
  `VariantId` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_czech_ci;

--
-- Vypisuji data pro tabulku `Transactions`
--

INSERT INTO `Transactions` (`ID`, `Date`, `Product`, `Price`, `Quantity`, `Place`, `OrderId`, `VariantId`) VALUES 
(1, '2026-01-10 10:00:00', 'Atlas', 290, 1, 'Eshop', 1, NULL),
(2, '2026-01-15 14:30:00', 'Nox', 390, 1, 'Eshop', 2, NULL),
(3, '2026-01-25 09:15:00', 'Klíčenka velká', 190, 1, 'Eshop', 3, NULL),
(4, '2026-02-05 11:20:00', 'Vulcan', 490, 1, 'Eshop', 4, NULL),
(5, '2026-02-14 16:45:00', 'Dračí vejce', 250, 1, 'Eshop', 5, 1),
(6, '2026-02-22 08:30:00', 'Sam', 330, 1, 'Eshop', 6, NULL),
(7, '2026-03-03 13:10:00', 'Nami', 390, 1, 'Eshop', 7, NULL),
(8, '2026-03-12 15:55:00', 'Bea', 290, 1, 'Eshop', 8, NULL),
(9, '2026-03-24 10:00:00', 'Gekko', 450, 1, 'Eshop', 9, NULL),
(100, '2026-04-02 14:30:00', 'Atlas', 290, 1, 'Eshop', 100, NULL),
(101, '2026-04-08 10:15:00', 'Nox', 390, 1, 'Eshop', 101, NULL),
(102, '2026-04-15 16:45:00', 'Gekko', 450, 1, 'Eshop', 102, NULL),
(103, '2026-04-22 09:00:00', 'Sam', 330, 1, 'Eshop', 103, NULL),
(104, '2026-05-01 09:00:00', 'Atlas', 290, 1, 'Eshop', 104, NULL),
(1041, '2026-05-01 09:00:00', 'Dračí vejce', 250, 1, 'Eshop', 104, NULL),
(105, '2026-05-01 11:30:00', 'Gekko', 450, 1, 'Eshop', 105, NULL),
(106, '2026-05-01 14:15:00', 'Zed', 490, 1, 'Eshop', 106, NULL),
(107, '2026-05-01 16:45:00', 'Sam', 330, 1, 'Eshop', 107, NULL),
(108, '2026-05-01 19:20:00', 'Nami', 390, 1, 'Eshop', 108, NULL),
(109, '2026-05-02 10:00:00', 'Vulcan', 490, 1, 'Eshop', 109, NULL),
(110, '2026-05-02 12:30:00', 'Dračí vejce', 250, 1, 'Eshop', 110, NULL),
(1101, '2026-05-02 12:30:00', 'Klíčenka malá', 150, 2, 'Eshop', 110, NULL),
(111, '2026-05-02 15:15:00', 'Gekko', 450, 1, 'Eshop', 111, NULL),
(112, '2026-05-02 18:00:00', 'Leo', 390, 1, 'Eshop', 112, NULL),
(113, '2026-05-02 20:45:00', 'Atlas', 290, 1, 'Eshop', 113, NULL),
(114, '2026-05-03 08:30:00', 'Max', 1890, 1, 'Eshop', 114, NULL),
(115, '2026-05-03 11:20:00', 'Neo', 370, 1, 'Eshop', 115, NULL),
(1151, '2026-05-03 11:20:00', 'Sam', 330, 1, 'Eshop', 115, NULL),
(1152, '2026-05-03 11:20:00', 'Atlas', 290, 1, 'Eshop', 115, NULL),
(116, '2026-05-03 14:10:00', 'Dračí překvapení', 350, 1, 'Eshop', 116, NULL),
(117, '2026-05-03 16:45:00', 'Zal', 490, 1, 'Eshop', 117, NULL),
(118, '2026-05-03 19:30:00', 'Bea', 290, 1, 'Eshop', 118, NULL),
(200, '2026-01-20 09:15:00', 'Klíčenka malá', 150, 1, 'Praha', NULL, NULL),
(201, '2026-01-20 10:30:00', 'Dračí vejce', 250, 1, 'Praha', NULL, 1),
(202, '2026-01-20 11:45:00', 'Atlas', 290, 1, 'Praha', NULL, NULL),
(203, '2026-01-20 13:00:00', 'Nox', 390, 1, 'Praha', NULL, NULL),
(204, '2026-01-20 14:15:00', 'Sam', 330, 1, 'Praha', NULL, NULL),
(205, '2026-02-15 09:00:00', 'Leo', 390, 1, 'Praha', NULL, NULL),
(206, '2026-02-15 10:15:00', 'Gekko', 450, 1, 'Praha', NULL, NULL),
(207, '2026-02-15 11:30:00', 'Ash', 390, 1, 'Praha', NULL, NULL),
(208, '2026-02-15 12:45:00', 'Figi', 350, 1, 'Praha', NULL, NULL),
(209, '2026-02-15 14:00:00', 'Volt', 350, 1, 'Praha', NULL, NULL),
(210, '2026-03-20 09:30:00', 'Zed', 490, 1, 'Praha', NULL, NULL),
(211, '2026-03-20 10:45:00', 'Enno', 390, 1, 'Praha', NULL, NULL),
(212, '2026-03-20 12:00:00', 'Max', 1890, 1, 'Praha', NULL, NULL),
(213, '2026-03-20 13:15:00', 'Dračí překvapení', 350, 2, 'Praha', NULL, NULL),
(214, '2026-03-20 14:30:00', 'Klíčenka malá', 150, 5, 'Praha', NULL, NULL),
(215, '2026-03-20 15:45:00', 'Dračí vejce svítící', 290, 1, 'Praha', NULL, NULL),
(300, '2026-05-05 09:00:00', 'Klíčenka malá', 150, 2, 'Brno', NULL, NULL),
(301, '2026-05-05 09:15:00', 'Dračí vejce', 250, 1, 'Brno', NULL, NULL),
(302, '2026-05-05 09:30:00', 'Atlas', 290, 1, 'Brno', NULL, NULL),
(303, '2026-05-05 09:45:00', 'Nox', 390, 1, 'Brno', NULL, NULL),
(304, '2026-05-05 10:00:00', 'Sam', 330, 2, 'Brno', NULL, NULL),
(305, '2026-05-05 10:15:00', 'Leo', 390, 1, 'Brno', NULL, NULL),
(306, '2026-05-05 10:30:00', 'Zal', 490, 1, 'Brno', NULL, NULL),
(307, '2026-05-05 10:45:00', 'Gekko', 450, 2, 'Brno', NULL, NULL),
(308, '2026-05-05 11:00:00', 'Ash', 390, 1, 'Brno', NULL, NULL),
(309, '2026-05-05 11:15:00', 'Figi', 350, 1, 'Brno', NULL, NULL),
(310, '2026-05-05 11:30:00', 'Volt', 350, 1, 'Brno', NULL, NULL),
(311, '2026-05-05 11:45:00', 'Zed', 490, 1, 'Brno', NULL, NULL),
(312, '2026-05-05 12:00:00', 'Enno', 390, 1, 'Brno', NULL, NULL),
(313, '2026-05-05 12:15:00', 'Max', 1890, 1, 'Brno', NULL, NULL),
(314, '2026-05-05 12:30:00', 'Dračí překvapení', 350, 2, 'Brno', NULL, NULL),
(315, '2026-05-05 12:45:00', 'Bea', 290, 1, 'Brno', NULL, NULL),
(316, '2026-05-05 13:00:00', 'Bella', 290, 1, 'Brno', NULL, NULL),
(317, '2026-05-05 13:15:00', 'Zeus', 490, 1, 'Brno', NULL, NULL),
(318, '2026-05-05 13:30:00', 'Neo', 370, 1, 'Brno', NULL, NULL),
(319, '2026-05-05 13:45:00', 'Venom', 490, 1, 'Brno', NULL, NULL),
(400, '2026-05-05 14:00:00', 'Klíčenka malá', 150, 5, 'Třebíč', NULL, NULL),
(401, '2026-05-05 14:15:00', 'Atlas', 290, 2, 'Třebíč', NULL, NULL),
(402, '2026-05-05 14:30:00', 'Sam', 330, 1, 'Třebíč', NULL, NULL),
(403, '2026-05-05 14:45:00', 'Vulcan', 490, 1, 'Třebíč', NULL, NULL),
(404, '2026-05-05 15:00:00', 'Dračí vejce', 250, 3, 'Třebíč', NULL, NULL),
(405, '2026-05-05 15:15:00', 'Leo', 390, 1, 'Třebíč', NULL, NULL),
(406, '2026-05-05 15:30:00', 'Gekko', 450, 1, 'Třebíč', NULL, NULL),
(407, '2026-05-05 15:45:00', 'Nami', 390, 1, 'Třebíč', NULL, NULL),
(408, '2026-05-05 16:00:00', 'Ash', 390, 1, 'Třebíč', NULL, NULL),
(409, '2026-05-05 16:15:00', 'Volt', 350, 2, 'Třebíč', NULL, NULL),
(410, '2026-05-05 16:30:00', 'Zed', 490, 1, 'Třebíč', NULL, NULL),
(411, '2026-05-05 16:45:00', 'Enno', 390, 1, 'Třebíč', NULL, NULL),
(412, '2026-05-05 17:00:00', 'Zal', 490, 1, 'Třebíč', NULL, NULL),
(413, '2026-05-05 17:15:00', 'Bea', 290, 1, 'Třebíč', NULL, NULL),
(414, '2026-05-05 17:30:00', 'Bella', 290, 1, 'Třebíč', NULL, NULL),
(415, '2026-05-05 17:45:00', 'Neo', 370, 2, 'Třebíč', NULL, NULL),
(416, '2026-05-05 18:00:00', 'Nux', 250, 1, 'Třebíč', NULL, NULL),
(417, '2026-05-05 18:15:00', 'Max', 1890, 1, 'Třebíč', NULL, NULL),
(418, '2026-05-05 18:30:00', 'Dračí překvapení', 350, 3, 'Třebíč', NULL, NULL),
(419, '2026-05-05 18:45:00', 'Venom', 490, 1, 'Třebíč', NULL, NULL),
(500, '2026-04-26 10:00:00', 'Theo', 190, 1, 'Kutná Hora', NULL, NULL),
(501, '2026-04-26 11:30:00', 'Lux', 250, 1, 'Kutná Hora', NULL, NULL),
(502, '2026-04-26 14:15:00', 'Bax', 250, 1, 'Kutná Hora', NULL, NULL),
(503, '2026-04-26 16:00:00', 'Atlas', 290, 1, 'Kutná Hora', NULL, NULL),
(504, '2026-04-27 09:30:00', 'Kai', 390, 1, 'Pardubice', NULL, NULL),
(505, '2026-04-27 10:45:00', 'Ori', 190, 2, 'Pardubice', NULL, NULL),
(506, '2026-04-27 13:00:00', 'Hal', 330, 1, 'Pardubice', NULL, NULL),
(507, '2026-04-28 10:15:00', 'Forest', 490, 1, 'Hradec Králové', NULL, NULL),
(508, '2026-04-28 11:00:00', 'Ryu', 490, 1, 'Hradec Králové', NULL, NULL),
(509, '2026-04-28 14:30:00', 'Nemo', 330, 1, 'Hradec Králové', NULL, NULL),
(510, '2026-04-28 15:45:00', 'Sam', 330, 1, 'Hradec Králové', NULL, NULL),
(511, '2026-04-29 09:00:00', 'Dračí vejce mega', 350, 1, 'Olomouc', NULL, NULL),
(512, '2026-04-29 11:30:00', 'Kelvin', 450, 1, 'Olomouc', NULL, NULL),
(513, '2026-04-29 13:45:00', 'Klíčenka malá', 150, 3, 'Olomouc', NULL, NULL),
(514, '2026-04-30 10:30:00', 'Vox', 590, 1, 'Jihlava', NULL, NULL),
(515, '2026-04-30 12:15:00', 'Zephyr', 990, 1, 'Jihlava', NULL, NULL),
(516, '2026-04-30 14:00:00', 'Dračí překvapení mega', 550, 2, 'Jihlava', NULL, NULL);



-- --------------------------------------------------------

--
-- Struktura tabulky `Users`
--

DROP TABLE IF EXISTS `Users`;
CREATE TABLE `Users` (
  `Id` int(10) NOT NULL,
  `Email` varchar(48) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `Name` varchar(48) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `Surname` varchar(48) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `Password` char(60) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `Admin` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf32 COLLATE=utf32_general_ci;

--
-- Vypisuji data pro tabulku `Users`
--

INSERT INTO `Users` (`Id`, `Email`, `Name`, `Surname`, `Password`, `Admin`) VALUES 
(1, 'admin@drackov.cz', 'Admin', 'User', '$2y$10$fvOQLvKsfkdumN.g2odqMuPGBwMtv4LjxJI6ClVbWnzZYgxi9mQTe', 1),
(2, 'user@drackov.cz', 'Test', 'User', '$2y$10$fvOQLvKsfkdumN.g2odqMuPGBwMtv4LjxJI6ClVbWnzZYgxi9mQTe', 0);


--
-- Indexy pro exportované tabulky
--

--
-- Indexy pro tabulku `DiscountCodes`
--
ALTER TABLE `DiscountCodes`
  ADD PRIMARY KEY (`Id`);

--
-- Indexy pro tabulku `Events`
--
ALTER TABLE `Events`
  ADD PRIMARY KEY (`ID`);

--
-- Indexy pro tabulku `Newsletter`
--
ALTER TABLE `Newsletter`
  ADD PRIMARY KEY (`id`);

--
-- Indexy pro tabulku `Printers`
--
ALTER TABLE `Printers`
  ADD PRIMARY KEY (`id`);

--
-- Indexy pro tabulku `Printer_service`
--
ALTER TABLE `Printer_service`
  ADD PRIMARY KEY (`id`),
  ADD KEY `printer_id` (`printer_id`);

--
-- Indexy pro tabulku `ProductImg`
--
ALTER TABLE `ProductImg`
  ADD PRIMARY KEY (`Id`);

--
-- Indexy pro tabulku `Products`
--
ALTER TABLE `Products`
  ADD PRIMARY KEY (`ID`);

--
-- Indexy pro tabulku `ProductVariants`
--
ALTER TABLE `ProductVariants`
  ADD PRIMARY KEY (`Id`);

--
-- Indexy pro tabulku `Users`
--
ALTER TABLE `Users`
  ADD PRIMARY KEY (`Id`);

--
-- AUTO_INCREMENT pro tabulky
--

--
-- AUTO_INCREMENT pro tabulku `DiscountCodes`
--
ALTER TABLE `DiscountCodes`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pro tabulku `Events`
--
ALTER TABLE `Events`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT pro tabulku `Newsletter`
--
ALTER TABLE `Newsletter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pro tabulku `Printers`
--
ALTER TABLE `Printers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pro tabulku `Printer_service`
--
ALTER TABLE `Printer_service`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT pro tabulku `ProductImg`
--
ALTER TABLE `ProductImg`
  MODIFY `Id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=178;

--
-- AUTO_INCREMENT pro tabulku `Products`
--
ALTER TABLE `Products`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9794;

--
-- AUTO_INCREMENT pro tabulku `ProductVariants`
--
ALTER TABLE `ProductVariants`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pro tabulku `Users`
--
ALTER TABLE `Users`
  MODIFY `Id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;


-- AUTOMATICALLY GENERATED BULK DATA
-- bulk end
