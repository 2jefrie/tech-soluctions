-- MySQL dump 10.13  Distrib 8.0.42, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: proyecto
-- ------------------------------------------------------
-- Server version	5.5.5-10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `administrador`
--

DROP TABLE IF EXISTS `administrador`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `administrador` (
  `idAdmin` int(11) NOT NULL AUTO_INCREMENT,
  `Nombre` varchar(25) NOT NULL,
  `Apellido` varchar(25) DEFAULT NULL,
  `Telefono` varchar(25) NOT NULL,
  `Correo` varchar(20) NOT NULL,
  `Contrasena` varchar(300) NOT NULL,
  `Estado` tinyint(4) DEFAULT 0,
  `Roll` tinyint(4) DEFAULT 0,
  PRIMARY KEY (`idAdmin`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `administrador`
--

LOCK TABLES `administrador` WRITE;
/*!40000 ALTER TABLE `administrador` DISABLE KEYS */;
INSERT INTO `administrador` VALUES (1,'Jefrye','Choxom','45123232','jefrye@gmail.com','$2y$10$jDSJdeFq6i6qlQh/jnKJ6.M1uThFtD/6eip0JvknrmFUJxmZFazJS',1,1),(2,'Eduardo','Hernández','20251117','edu@gmail.com','$2y$10$qQ.iILENMhPed/zGT8HgGeoEwjPiHqHppaM95HBNlmbuafZ22GJ3y',1,0),(3,'Julia','choxom','23657814','ju@gmail.com','$2y$10$cSm78owThMy9bp91c3sqJ.P9bgPqTZm65k3dVDjddIqeDa9FgMN1.',1,0),(5,'denzel','mejia','587856','denzel@gmail.com','123',0,0);
/*!40000 ALTER TABLE `administrador` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cliente`
--

DROP TABLE IF EXISTS `cliente`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cliente` (
  `idCliente` int(11) NOT NULL AUTO_INCREMENT,
  `Nombre` varchar(25) NOT NULL,
  `Apellido` varchar(25) NOT NULL,
  `Telefono` varchar(25) NOT NULL,
  `Telefono_A` varchar(15) DEFAULT NULL,
  `Correo` varchar(25) NOT NULL,
  PRIMARY KEY (`idCliente`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cliente`
--

LOCK TABLES `cliente` WRITE;
/*!40000 ALTER TABLE `cliente` DISABLE KEYS */;
INSERT INTO `cliente` VALUES (1,'Jefrie','Choxom','45123232','98765432','jefrie@gmail.com'),(2,'Jefrye','Choxom','45451223','22129845','jefrye@gmail.com');
/*!40000 ALTER TABLE `cliente` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `equipo`
--

DROP TABLE IF EXISTS `equipo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `equipo` (
  `idEquipo` int(11) NOT NULL AUTO_INCREMENT,
  `Tipo_E` varchar(25) NOT NULL,
  PRIMARY KEY (`idEquipo`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `equipo`
--

LOCK TABLES `equipo` WRITE;
/*!40000 ALTER TABLE `equipo` DISABLE KEYS */;
INSERT INTO `equipo` VALUES (1,'Computadora de escritorio'),(2,'Laptop'),(3,'Impresora');
/*!40000 ALTER TABLE `equipo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estado`
--

DROP TABLE IF EXISTS `estado`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `estado` (
  `idEstado` int(11) NOT NULL AUTO_INCREMENT,
  `N_estado` varchar(15) NOT NULL DEFAULT 'Activo',
  PRIMARY KEY (`idEstado`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estado`
--

LOCK TABLES `estado` WRITE;
/*!40000 ALTER TABLE `estado` DISABLE KEYS */;
INSERT INTO `estado` VALUES (1,'En proceso'),(2,'Pendiente'),(3,'Finalizado'),(4,'Cancelado');
/*!40000 ALTER TABLE `estado` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hoja_servicio`
--

DROP TABLE IF EXISTS `hoja_servicio`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hoja_servicio` (
  `idHoja_Servicio` int(11) NOT NULL AUTO_INCREMENT,
  `Equipo_idEquipo` int(11) NOT NULL,
  `Marca` varchar(45) DEFAULT NULL,
  `Modelo` varchar(45) DEFAULT NULL,
  `Detalles` text DEFAULT NULL,
  `Tipo_Disco` varchar(20) DEFAULT NULL,
  `Capacidad_Disco` varchar(45) DEFAULT NULL,
  `RAM` varchar(15) DEFAULT NULL,
  `Tarjeta_grafica` varchar(45) DEFAULT NULL,
  `Procesador` varchar(15) DEFAULT NULL,
  `Fecha_Ingreso` date DEFAULT NULL,
  `Diagnostico` text DEFAULT NULL,
  `Trabajo_idTrabajo` int(11) NOT NULL,
  `Cliente_idCliente` int(11) NOT NULL,
  `Admin_idAdmin` int(11) NOT NULL,
  `Estado_idEstado` int(11) NOT NULL,
  `Fecha_Entrega` date DEFAULT NULL,
  `Metodo_p_idMetodo_p` int(11) NOT NULL,
  `Total` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`idHoja_Servicio`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hoja_servicio`
--

LOCK TABLES `hoja_servicio` WRITE;
/*!40000 ALTER TABLE `hoja_servicio` DISABLE KEYS */;
INSERT INTO `hoja_servicio` VALUES (1,1,'Dell','Optiplex 350','ssdfsa','HDD','480 GB','32gb','Intel IRIS xe','Intel i7','2026-05-02','dasfsd',1,1,1,2,'2026-05-13',1,'250'),(2,2,'Lenovo','Ideapad','sadsfdgh','SSD','200GB','16 GB','Intel IRIS xe','Intel i5','2026-05-08','asdfdgfn',2,2,1,4,'2026-05-26',1,'275'),(3,1,'Lenovo','dsfg','sadfghm,jhfdsadfnmjhkgf','dsffgfh','sadfgh','dasfg','sadff','ssdfghm','2026-04-14','sdfdgrhfjmnbvcdfghjk',1,1,3,2,'2026-05-08',2,'250');
/*!40000 ALTER TABLE `hoja_servicio` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `metodo_p`
--

DROP TABLE IF EXISTS `metodo_p`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `metodo_p` (
  `idMetodo_p` int(11) NOT NULL AUTO_INCREMENT,
  `Metodo` varchar(20) NOT NULL,
  PRIMARY KEY (`idMetodo_p`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `metodo_p`
--

LOCK TABLES `metodo_p` WRITE;
/*!40000 ALTER TABLE `metodo_p` DISABLE KEYS */;
INSERT INTO `metodo_p` VALUES (1,'Efectivo'),(2,'Transerencia');
/*!40000 ALTER TABLE `metodo_p` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `trabajo`
--

DROP TABLE IF EXISTS `trabajo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `trabajo` (
  `idTrabajo` int(11) NOT NULL AUTO_INCREMENT,
  `TipoS` varchar(50) NOT NULL,
  `Descripcion` varchar(300) DEFAULT NULL,
  `Costo` varchar(3) DEFAULT NULL,
  `Imagen` varchar(100) DEFAULT NULL,
  `Estado` tinyint(4) DEFAULT 1,
  PRIMARY KEY (`idTrabajo`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `trabajo`
--

LOCK TABLES `trabajo` WRITE;
/*!40000 ALTER TABLE `trabajo` DISABLE KEYS */;
INSERT INTO `trabajo` VALUES (1,'Mantenimiento Preventivo','Mantenimiento para preveer fallas antes de que se dañe el equipo','250','1779817314_Captura de pantalla 2026-04-22 083009.png',1),(2,'Mantenimiento Correctivo ','Mantenimiento para corregir fallas que se encuentren en el equipo.','275','1779817334_Captura de pantalla 2026-04-22 083448.png',1),(3,'Purgado de Mangeras ','Procedimiento diseñado para eliminar burbujas de aire y obstrucciones en los conductos o cartuchos.','275','1779817375_Captura de pantalla 2026-05-19 085345.png',1),(4,'Formato e instalacion de programas basicos ','Proceso de limpiar el almacenamiento de un equipo (eliminando virus, errores y archivos) para reinstalar un sistema operativo nuevo y configurarlo con las aplicaciones necesarias.','250','1779817487_Captura de pantalla 2026-05-19 110646.png',1);
/*!40000 ALTER TABLE `trabajo` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-05-27  0:01:27
