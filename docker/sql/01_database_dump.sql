/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-12.0.2-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: vaiicko_db
-- ------------------------------------------------------
-- Server version	12.0.2-MariaDB-ubu2404

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `event_years`
--

DROP TABLE IF EXISTS `event_years`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `event_years` (
  `id` int(11) NOT NULL,
  `year` smallint(6) NOT NULL,
  `pocet_ucastnikov` int(11) NOT NULL DEFAULT 0,
  `is_closed` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `year` (`year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event_years`
--

LOCK TABLES `event_years` WRITE;
/*!40000 ALTER TABLE `event_years` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `event_years` VALUES
(2025,2025,5,0),
(2026,2026,5,0),
(2027,2027,4,0);
/*!40000 ALTER TABLE `event_years` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `participants`
--

DROP TABLE IF EXISTS `participants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `participants` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `birth_date` date NOT NULL,
  `event_year_id` int(11) NOT NULL,
  `time` time DEFAULT NULL,
  `category` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_participants_event_year` (`event_year_id`),
  CONSTRAINT `fk_participants_event_year` FOREIGN KEY (`event_year_id`) REFERENCES `event_years` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `chk_participant_category` CHECK (`category` in ('mu┼ż','┼żena'))
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `participants`
--

LOCK TABLES `participants` WRITE;
/*!40000 ALTER TABLE `participants` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `participants` VALUES
(1,'Jan','Novak','jan.novak@example.com','1999-03-15',2025,'00:42:15','mu┼ż'),
(2,'Peter','Kovac','peter.kovac@example.com','2001-07-22',2025,'00:38:40','mu┼ż'),
(3,'Martin','Polak','martin.polak@example.com','1998-11-05',2025,'00:51:12','mu┼ż'),
(4,'Eva','Kralova','eva.kralova@example.com','2002-06-18',2025,'00:46:30','┼żena'),
(5,'Lucia','Biela','lucia.biela@example.com','2000-09-10',2025,'00:55:05','┼żena'),
(6,'Tomas','Horvath','tomas.horvath@example.com','1997-02-25',2026,'00:36:18','mu┼ż'),
(7,'Marek','Svec','marek.svec@example.com','2003-12-01',2026,'00:44:52','mu┼ż'),
(8,'Zuzana','Mala','zuzana.mala@example.com','2001-04-14',2026,'00:49:35','┼żena'),
(9,'Andrea','Hudakova','andrea.hudakova@example.com','1999-08-30',2026,'00:41:09','┼żena'),
(10,'Michal','Fedor','michal.fedor@example.com','2002-10-07',2026,'00:53:21','mu┼ż'),
(11,'Samuel','Urban','samuel.urban@example.com','2000-01-12',2027,'01:27:45','mu┼ż'),
(12,'Daniel','Balaz','daniel.balaz@example.com','1998-05-19',2027,NULL,'mu┼ż'),
(13,'Katarina','Vargova','katarina.vargova@example.com','2003-03-08',2027,NULL,'┼żena'),
(14,'Filip','Mikula','filip.mikula@example.com','2001-09-27',2027,NULL,'mu┼ż');
/*!40000 ALTER TABLE `participants` ENABLE KEYS */;
UNLOCK TABLES;
commit;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_uca1400_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/  /*!50003 TRIGGER participants_after_insert
    AFTER INSERT ON participants
    FOR EACH ROW
    UPDATE event_years
    SET pocet_ucastnikov = pocet_ucastnikov + 1
    WHERE id = NEW.event_year_id */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_uca1400_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/  /*!50003 TRIGGER participants_after_update
    AFTER UPDATE ON participants
    FOR EACH ROW
    UPDATE event_years AS e
    SET pocet_ucastnikov = (
        SELECT COUNT(*)
        FROM participants AS p
        WHERE p.event_year_id = e.id
    )
    WHERE e.id IN (OLD.event_year_id, NEW.event_year_id) */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_uca1400_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/  /*!50003 TRIGGER participants_after_delete
    AFTER DELETE ON participants
    FOR EACH ROW
    UPDATE event_years
    SET pocet_ucastnikov = pocet_ucastnikov - 1
    WHERE id = OLD.event_year_id */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  CONSTRAINT `chk_user_role` CHECK (`role` in ('admin','organizer'))
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `users` VALUES
(1,'admin','$2y$12$uGycNVjFzDpmnMKkPnhsyOrirWDRxMWM8qZdJjnPkfrtWgETTVjZe','admin'),
(2,'organizator','$2y$12$XcdRIj/bXqIT9QDDPVJ.u.69d1bl9mObZQduX1UVJLq1tnDQtYVHC','organizer');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
commit;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-12-02 10:39:07
