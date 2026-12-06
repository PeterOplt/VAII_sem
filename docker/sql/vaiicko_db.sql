-- Adminer 6.2.0 MariaDB 13.0.2-MariaDB-ubu2604 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `drivers`;
CREATE TABLE `drivers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `firstName` varchar(50) NOT NULL,
  `lastName` varchar(50) NOT NULL,
  `number` int(11) NOT NULL,
  `nationality` varchar(50) NOT NULL,
  `teamId` int(11) DEFAULT NULL,
  `imagePath` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `teamId` (`teamId`),
  CONSTRAINT `1` FOREIGN KEY (`teamId`) REFERENCES `teams` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `drivers` (`id`, `firstName`, `lastName`, `number`, `nationality`, `teamId`, `imagePath`) VALUES
(1,	'Lando',	'Norris',	4,	'Veľká Británia',	1,	NULL),
(2,	'Oscar',	'Piastri',	81,	'Austrália',	1,	NULL),
(3,	'Charles',	'Leclerc',	16,	'Monako',	2,	NULL),
(4,	'Lewis',	'Hamilton',	44,	'Veľká Británia',	2,	NULL),
(5,	'Max',	'Verstappen',	1,	'Holandsko',	3,	NULL),
(6,	'Isack',	'Hadjar',	6,	'Francúzsko',	3,	NULL),
(7,	'George',	'Russell',	63,	'Veľká Británia',	4,	NULL),
(8,	'Kimi',	'Antonelli',	12,	'Taliansko',	4,	NULL),
(9,	'Fernando',	'Alonso',	14,	'Španielsko',	5,	NULL),
(10,	'Lance',	'Stroll',	18,	'Kanada',	5,	NULL),
(11,	'Pierre',	'Gasly',	10,	'Francúzsko',	6,	NULL),
(12,	'Franco',	'Colapinto',	43,	'Argentína',	6,	NULL),
(13,	'Alexander',	'Albon',	23,	'Thajsko',	7,	NULL),
(14,	'Carlos',	'Sainz',	55,	'Španielsko',	7,	NULL),
(15,	'Liam',	'Lawson',	30,	'Nový Zéland',	8,	NULL),
(16,	'Arvid',	'Lindblad',	41,	'Veľká Británia',	8,	NULL),
(17,	'Esteban',	'Ocon',	31,	'Francúzsko',	9,	NULL),
(18,	'Oliver',	'Bearman',	87,	'Veľká Británia',	9,	NULL),
(19,	'Nico',	'Hülkenberg',	27,	'Nemecko',	10,	NULL),
(20,	'Gabriel',	'Bortoleto',	5,	'Brazília',	10,	NULL),
(21,	'Sergio',	'Pérez',	11,	'Mexiko',	11,	NULL),
(22,	'Valtteri',	'Bottas',	77,	'Fínsko',	11,	NULL);

DROP TABLE IF EXISTS `predictions`;
CREATE TABLE `predictions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `userId` int(11) NOT NULL,
  `raceId` int(11) NOT NULL,
  `predictedP1DriverId` int(11) NOT NULL,
  `predictedP2DriverId` int(11) NOT NULL,
  `predictedP3DriverId` int(11) NOT NULL,
  `pointsEarned` int(11) NOT NULL DEFAULT 0,
  `createdAt` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `userId` (`userId`,`raceId`),
  KEY `raceId` (`raceId`),
  KEY `predictedP1DriverId` (`predictedP1DriverId`),
  KEY `predictedP2DriverId` (`predictedP2DriverId`),
  KEY `predictedP3DriverId` (`predictedP3DriverId`),
  CONSTRAINT `1` FOREIGN KEY (`userId`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `2` FOREIGN KEY (`raceId`) REFERENCES `races` (`id`) ON DELETE CASCADE,
  CONSTRAINT `3` FOREIGN KEY (`predictedP1DriverId`) REFERENCES `drivers` (`id`),
  CONSTRAINT `4` FOREIGN KEY (`predictedP2DriverId`) REFERENCES `drivers` (`id`),
  CONSTRAINT `5` FOREIGN KEY (`predictedP3DriverId`) REFERENCES `drivers` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `predictions` (`id`, `userId`, `raceId`, `predictedP1DriverId`, `predictedP2DriverId`, `predictedP3DriverId`, `pointsEarned`, `createdAt`) VALUES
(1,	2,	4,	2,	5,	3,	30,	'2026-07-17 20:00:00'),
(2,	2,	5,	5,	1,	4,	16,	'2026-09-04 18:30:00'),
(3,	2,	6,	5,	1,	3,	16,	'2026-10-30 21:15:00'),
(4,	2,	7,	1,	5,	2,	0,	'2026-11-05 19:00:00'),
(5,	3,	4,	5,	2,	3,	16,	'2026-07-18 10:00:00'),
(6,	3,	5,	5,	4,	1,	30,	'2026-09-05 12:00:00'),
(7,	3,	6,	3,	1,	5,	9,	'2026-10-31 09:45:00'),
(8,	3,	7,	5,	1,	3,	0,	'2026-11-06 08:30:00'),
(9,	4,	4,	1,	7,	8,	0,	'2026-07-18 22:00:00'),
(10,	4,	5,	5,	7,	4,	13,	'2026-09-05 23:10:00'),
(11,	4,	6,	1,	5,	8,	20,	'2026-11-01 08:00:00'),
(12,	2,	8,	17,	14,	2,	0,	'2026-11-12 22:04:40'),
(16,	4,	9,	3,	2,	20,	0,	'2026-11-27 16:29:39');

DROP TABLE IF EXISTS `races`;
CREATE TABLE `races` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `country` varchar(100) NOT NULL,
  `location` varchar(255) NOT NULL,
  `circuitName` varchar(255) NOT NULL,
  `raceDate` datetime NOT NULL,
  `laps` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `imagePath` varchar(255) DEFAULT NULL,
  `resultP1DriverId` int(11) DEFAULT NULL,
  `resultP2DriverId` int(11) DEFAULT NULL,
  `resultP3DriverId` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `resultP1DriverId` (`resultP1DriverId`),
  KEY `resultP2DriverId` (`resultP2DriverId`),
  KEY `resultP3DriverId` (`resultP3DriverId`),
  CONSTRAINT `1` FOREIGN KEY (`resultP1DriverId`) REFERENCES `drivers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `2` FOREIGN KEY (`resultP2DriverId`) REFERENCES `drivers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `3` FOREIGN KEY (`resultP3DriverId`) REFERENCES `drivers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `races` (`id`, `name`, `country`, `location`, `circuitName`, `raceDate`, `laps`, `description`, `imagePath`, `resultP1DriverId`, `resultP2DriverId`, `resultP3DriverId`) VALUES
(1,	'Veľká cena Austrálie',	'Austrália',	'Melbourne',	'Albert Park Circuit',	'2026-03-08 05:00:00',	52,	'Úvodné preteky sezóny na pouličnom okruhu v parku okolo jazera.',	NULL,	5,	1,	7),
(2,	'Veľká cena Monaka',	'Monako',	'Monte Carlo',	'Circuit de Monaco',	'2026-06-07 15:00:00',	78,	'Najslávnejšie pouličné preteky s minimom možností na predbiehanie.',	NULL,	3,	1,	2),
(3,	'Veľká cena Veľkej Británie',	'Veľká Británia',	'Silverstone',	'Silverstone Circuit',	'2026-12-05 16:00:00',	52,	'Rýchly okruh na bývalom letisku, domov britskej F1.',	NULL,	1,	2,	5),
(4,	'Veľká cena Belgicka',	'Belgicko',	'Stavelot',	'Circuit de Spa-Francorchamps',	'2026-07-19 15:00:00',	44,	'Najdlhší okruh kalendára so slávnou zákrutou Eau Rouge.',	NULL,	2,	5,	3),
(5,	'Veľká cena Talianska',	'Taliansko',	'Monza',	'Autodromo Nazionale Monza',	'2026-09-06 15:00:00',	53,	'Chrám rýchlosti s najvyššími priemernými rýchlosťami v sezóne.',	NULL,	5,	4,	1),
(6,	'Veľká cena Mexika',	'Mexiko',	'Mexico City',	'Autódromo Hermanos Rodríguez',	'2026-11-01 21:00:00',	71,	'Okruh vo vysokej nadmorskej výške s výnimočnou atmosférou na štadióne.',	NULL,	1,	5,	3),
(7,	'Veľká cena São Paula',	'Brazília',	'São Paulo',	'Autódromo José Carlos Pace',	'2026-11-08 18:00:00',	71,	'Krátky kopcovitý okruh Interlagos známy dramatickými pretekmi.',	NULL,	NULL,	NULL,	NULL),
(8,	'Veľká cena Las Vegas',	'USA',	'Las Vegas',	'Las Vegas Strip Circuit',	'2026-11-22 05:00:00',	50,	'Nočné preteky po slávnom bulvári Las Vegas Strip.',	NULL,	NULL,	NULL,	NULL),
(9,	'Veľká cena Kataru',	'Katar',	'Lusail',	'Lusail International Circuit',	'2026-11-29 17:00:00',	57,	'Rýchly okruh s plynulými zákrutami pod umelým osvetlením.',	NULL,	NULL,	NULL,	NULL),
(10,	'Veľká cena Abú Zabí',	'SAE',	'Abú Zabí',	'Yas Marina Circuit',	'2026-12-06 14:00:00',	58,	'Záverečné preteky sezóny za súmraku.',	NULL,	NULL,	NULL,	NULL);

DROP TABLE IF EXISTS `teams`;
CREATE TABLE `teams` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `baseLocation` varchar(255) NOT NULL,
  `powerUnit` varchar(255) NOT NULL,
  `logoPath` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `teams` (`id`, `name`, `baseLocation`, `powerUnit`, `logoPath`) VALUES
(1,	'McLaren',	'Woking, Spojené kráľovstvo',	'Mercedes',	NULL),
(2,	'Ferrari',	'Maranello, Taliansko',	'Ferrari',	NULL),
(3,	'Red Bull Racing',	'Milton Keynes, Spojené kráľovstvo',	'Red Bull Ford',	NULL),
(4,	'Mercedes',	'Brackley, Spojené kráľovstvo',	'Mercedes',	NULL),
(5,	'Aston Martin',	'Silverstone, Spojené kráľovstvo',	'Honda',	NULL),
(6,	'Alpine',	'Enstone, Spojené kráľovstvo',	'Mercedes',	NULL),
(7,	'Williams',	'Grove, Spojené kráľovstvo',	'Mercedes',	NULL),
(8,	'Racing Bulls',	'Faenza, Taliansko',	'Red Bull Ford',	NULL),
(9,	'Haas',	'Kannapolis, USA',	'Ferrari',	NULL),
(10,	'Audi',	'Hinwil, Švajčiarsko',	'Audi',	NULL),
(11,	'Cadillac',	'Fishers, USA',	'Ferrari',	NULL);

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `passwordHash` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `totalPoints` int(11) NOT NULL DEFAULT 0,
  `avatarPath` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `username`, `email`, `passwordHash`, `role`, `totalPoints`, `avatarPath`) VALUES
(1,	'admin',	'admin@f1hub.sk',	'$2y$10$9NS2UNFOMFwhmS4WsClGIOaC.YAgZYPc8UglyUgf1JDnb7JO4zOBK',	'admin',	0,	NULL),
(2,	'peter',	'peter@f1hub.sk',	'$2y$10$YPUjmDuE.z0nmWKL7p76C./htwR6Hv9UUMkU1/L.SAcElvPSFWll6',	'user',	62,	NULL),
(3,	'lucia',	'lucia@f1hub.sk',	'$2y$10$YPUjmDuE.z0nmWKL7p76C./htwR6Hv9UUMkU1/L.SAcElvPSFWll6',	'user',	55,	NULL),
(4,	'alex',	'alex@f1hub.sk',	'$2y$10$YPUjmDuE.z0nmWKL7p76C./htwR6Hv9UUMkU1/L.SAcElvPSFWll6',	'user',	33,	NULL),
(5,	'František',	'frano@gmail.sk',	'$2y$12$SYOyPNGxMJPhZWsicjs6W.5akEkUI8sqpHHNHk6M4M.00Q1RSVVyC',	'user',	0,	NULL);

DROP TABLE IF EXISTS `user_favorite_drivers`;
CREATE TABLE `user_favorite_drivers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `userId` int(11) NOT NULL,
  `driverId` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `userId` (`userId`,`driverId`),
  KEY `driverId` (`driverId`),
  CONSTRAINT `1` FOREIGN KEY (`userId`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `2` FOREIGN KEY (`driverId`) REFERENCES `drivers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `user_favorite_drivers` (`id`, `userId`, `driverId`) VALUES
(1,	2,	1),
(2,	2,	3),
(3,	2,	10),
(4,	3,	4),
(5,	3,	7),
(6,	4,	5);

-- 2026-12-06 21:30:19 UTC
