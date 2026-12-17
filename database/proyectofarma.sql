-- Base de datos de ejemplo de ProyectoFarma.
-- Todos los productos, marcas y pedidos son inventados. Los códigos EAN-13
-- empiezan por 200, un prefijo reservado para uso interno, así que no
-- coinciden con productos reales.
--
-- Usuario de prueba: demo / demo1234

SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS `proyectofarma` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `proyectofarma`;

CREATE TABLE `categoria` (
  `IDCategoria` int NOT NULL AUTO_INCREMENT,
  `NombreCategoria` varchar(50) NOT NULL,
  PRIMARY KEY (`IDCategoria`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `impuestos` (
  `IDImpuesto` int NOT NULL,
  `TipoImpuesto` varchar(50) NOT NULL,
  `PorcentajeImpuesto` decimal(5,2) NOT NULL,
  PRIMARY KEY (`IDImpuesto`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `marca` (
  `IDMarca` int NOT NULL AUTO_INCREMENT,
  `NombreMarca` varchar(50) NOT NULL,
  PRIMARY KEY (`IDMarca`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `productos` (
  `IDProducto` int NOT NULL AUTO_INCREMENT,
  `Referencia` varchar(50) DEFAULT NULL,
  `Nombre` varchar(512) DEFAULT NULL,
  `Enlace` varchar(512) DEFAULT NULL,
  `EAN13` varchar(13) DEFAULT NULL,
  `Resumen` varchar(512) DEFAULT NULL,
  `PrecioSinImpuestos` double DEFAULT NULL,
  `PrecioConImpuestos` double DEFAULT NULL,
  `PrecioMayorista` double DEFAULT NULL,
  `IDFiscal` int DEFAULT NULL,
  `IDCategoria` varchar(512) DEFAULT NULL,
  `IDMarca` int DEFAULT NULL,
  `Peso` double DEFAULT NULL,
  `URLImagen` varchar(512) DEFAULT NULL,
  PRIMARY KEY (`IDProducto`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `pedidos` (
  `IDPedido` int NOT NULL AUTO_INCREMENT,
  `Estado` varchar(50) NOT NULL,
  `ProductosFaltantes` text DEFAULT NULL,
  `Observaciones` text DEFAULT NULL,
  `Incidencias` text DEFAULT NULL,
  `Seguimiento` text DEFAULT NULL,
  PRIMARY KEY (`IDPedido`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- La contraseña se guarda cifrada con password_hash() de PHP.
CREATE TABLE `usuarios` (
  `nombre` varchar(50) NOT NULL,
  `passwd` varchar(255) NOT NULL,
  PRIMARY KEY (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `categoria` (`IDCategoria`, `NombreCategoria`) VALUES
(1, 'Higiene bucal'),
(2, 'Dermocosmética'),
(3, 'Protección solar'),
(4, 'Nutrición y suplementos'),
(5, 'Bebé y mamá'),
(6, 'Ortopedia'),
(7, 'Botiquín'),
(8, 'Higiene corporal');

INSERT INTO `impuestos` (`IDImpuesto`, `TipoImpuesto`, `PorcentajeImpuesto`) VALUES
(0, 'Sin impuesto', 0.00),
(1, 'General', 21.00),
(2, 'Reducido', 10.00),
(3, 'Superreducido', 4.00);

INSERT INTO `marca` (`IDMarca`, `NombreMarca`) VALUES
(1, 'Dentiva'),
(2, 'Cutialba'),
(3, 'Solarén'),
(4, 'Nutrisana'),
(5, 'Bebelind'),
(6, 'Ortovía'),
(7, 'Curafarm'),
(8, 'Aquaneva');

INSERT INTO `productos` (`IDProducto`, `Referencia`, `Nombre`, `Enlace`, `EAN13`, `Resumen`, `PrecioSinImpuestos`, `PrecioConImpuestos`, `PrecioMayorista`, `IDFiscal`, `IDCategoria`, `IDMarca`, `Peso`, `URLImagen`) VALUES
(1, 'PF-0001', 'Cepillo dental suave adulto', '', '2000000000015', 'Filamentos suaves para encías sensibles.', 2.95, 3.57, 2.06, 1, '1', 1, 0.03, ''),
(2, 'PF-0002', 'Pasta dentífrica con flúor 100 ml', '', '2000000000022', 'Protección anticaries para uso diario.', 3.80, 4.60, 2.66, 1, '1', 1, 0.12, ''),
(3, 'PF-0003', 'Colutorio sin alcohol 500 ml', '', '2000000000039', 'Aliento fresco sin irritar la mucosa.', 5.60, 6.78, 3.92, 1, '1', 1, 0.55, ''),
(4, 'PF-0004', 'Seda dental mentolada 50 m', '', '2000000000046', 'Limpieza entre dientes con sabor a menta.', 2.70, 3.27, 1.89, 1, '1', 1, 0.02, ''),
(5, 'PF-0005', 'Cepillos interdentales cónicos', '', '2000000000053', 'Seis unidades para espacios medianos.', 4.95, 5.99, 3.46, 1, '1', 1, 0.02, ''),
(6, 'PF-0006', 'Crema hidratante facial 50 ml', '', '2000000000060', 'Hidratación de 24 horas para piel normal o seca.', 14.90, 18.03, 10.43, 1, '2', 2, 0.08, ''),
(7, 'PF-0007', 'Sérum de vitamina C 30 ml', '', '2000000000077', 'Aporta luminosidad y unifica el tono.', 22.50, 27.22, 15.75, 1, '2', 2, 0.06, ''),
(8, 'PF-0008', 'Agua micelar 400 ml', '', '2000000000084', 'Desmaquilla y limpia sin aclarado.', 8.95, 10.83, 6.26, 1, '2', 2, 0.42, ''),
(9, 'PF-0009', 'Contorno de ojos 15 ml', '', '2000000000091', 'Reduce bolsas y ojeras.', 16.40, 19.84, 11.48, 1, '2', 2, 0.04, ''),
(10, 'PF-0010', 'Protector solar SPF 50 200 ml', '', '2000000000107', 'Protección muy alta resistente al agua.', 15.75, 19.06, 11.02, 1, '3', 3, 0.23, ''),
(11, 'PF-0011', 'Fluido solar facial SPF 50 50 ml', '', '2000000000114', 'Textura ligera de acabado invisible.', 13.20, 15.97, 9.24, 1, '3', 3, 0.07, ''),
(12, 'PF-0012', 'Aftersun reparador 200 ml', '', '2000000000121', 'Calma y repara la piel tras el sol.', 9.90, 11.98, 6.93, 1, '3', 3, 0.22, ''),
(13, 'PF-0013', 'Protector solar infantil SPF 50 200 ml', '', '2000000000138', 'Fórmula para pieles sensibles de niños.', 16.95, 20.51, 11.86, 1, '3,5', 3, 0.23, ''),
(14, 'PF-0014', 'Magnesio con vitamina B6, 60 comprimidos', '', '2000000000145', 'Contribuye a disminuir el cansancio.', 9.50, 10.45, 6.65, 2, '4', 4, 0.09, ''),
(15, 'PF-0015', 'Vitamina D3 1000 UI, 90 cápsulas', '', '2000000000152', 'Ayuda al mantenimiento de los huesos.', 8.25, 9.08, 5.77, 2, '4', 4, 0.05, ''),
(16, 'PF-0016', 'Colágeno con ácido hialurónico 300 g', '', '2000000000169', 'En polvo, sabor limón.', 24.90, 27.39, 17.43, 2, '4', 4, 0.32, ''),
(17, 'PF-0017', 'Probiótico 30 cápsulas', '', '2000000000176', 'Diez mil millones de bacterias por cápsula.', 17.40, 19.14, 12.18, 2, '4', 4, 0.04, ''),
(18, 'PF-0018', 'Omega 3, 60 perlas', '', '2000000000183', 'Aceite de pescado de alta pureza.', 12.60, 13.86, 8.82, 2, '4', 4, 0.08, ''),
(19, 'PF-0019', 'Crema del pañal 100 ml', '', '2000000000190', 'Protege y calma la zona del pañal.', 7.45, 9.01, 5.21, 1, '5', 5, 0.12, ''),
(20, 'PF-0020', 'Gel de baño bebé 500 ml', '', '2000000000206', 'Sin jabón y sin lágrimas.', 6.80, 8.23, 4.76, 1, '5', 5, 0.52, ''),
(21, 'PF-0021', 'Toallitas húmedas bebé, 72 unidades', '', '2000000000213', 'Con aloe vera y sin perfume.', 2.95, 3.57, 2.06, 1, '5', 5, 0.4, ''),
(22, 'PF-0022', 'Tobillera elástica talla M', '', '2000000000220', 'Sujeción ligera para el día a día.', 11.90, 12.38, 8.33, 3, '6', 6, 0.07, ''),
(23, 'PF-0023', 'Muñequera con férula talla única', '', '2000000000237', 'Inmoviliza la muñeca en reposo.', 18.50, 19.24, 12.95, 3, '6', 6, 0.11, ''),
(24, 'PF-0024', 'Medias de compresión normal talla 2', '', '2000000000244', 'Alivian la sensación de piernas cansadas.', 24.00, 24.96, 16.80, 3, '6', 6, 0.1, ''),
(25, 'PF-0025', 'Apósitos adhesivos surtidos, 40 unidades', '', '2000000000251', 'Varios tamaños para pequeñas heridas.', 3.40, 3.74, 2.38, 2, '7', 7, 0.05, ''),
(26, 'PF-0026', 'Suero fisiológico, 30 monodosis', '', '2000000000268', 'Limpieza nasal y ocular.', 4.20, 4.37, 2.94, 3, '7,5', 7, 0.2, ''),
(27, 'PF-0027', 'Termómetro digital', '', '2000000000275', 'Lectura en 60 segundos con aviso sonoro.', 6.95, 8.41, 4.87, 1, '7', 7, 0.03, ''),
(28, 'PF-0028', 'Gasas estériles 20 x 20, 25 sobres', '', '2000000000282', 'Algodón 100 % estéril.', 3.85, 4.24, 2.69, 2, '7', 7, 0.06, ''),
(29, 'PF-0029', 'Gel de ducha dermatológico 750 ml', '', '2000000000299', 'pH neutro para piel sensible.', 7.90, 9.56, 5.53, 1, '8', 8, 0.78, ''),
(30, 'PF-0030', 'Desodorante roll-on sin aluminio 50 ml', '', '2000000000305', 'Protección 48 horas.', 5.35, 6.47, 3.74, 1, '8', 8, 0.07, ''),
(31, 'PF-0031', 'Crema de manos reparadora 75 ml', '', '2000000000312', 'Para manos secas y agrietadas.', 4.60, 5.57, 3.22, 1, '8,2', 8, 0.09, ''),
(32, 'PF-0032', 'Champú suave uso frecuente 400 ml', '', '2000000000329', 'Lava sin resecar el cuero cabelludo.', 6.25, 7.56, 4.38, 1, '8', 8, 0.43, '');

INSERT INTO `pedidos` (`IDPedido`, `Estado`, `ProductosFaltantes`, `Observaciones`, `Incidencias`, `Seguimiento`) VALUES
(1, 'Listo', '', 'Entregado en mostrador.', '', ''),
(2, 'En proceso', 'Protector solar SPF 50 200 ml (x6)', 'Reposición para la campaña de verano.', '', 'Pendiente del proveedor'),
(3, 'En proceso', '', 'Pedido semanal de suplementos.', 'Llegó una caja dañada', 'Reclamación abierta'),
(4, 'Listo', '', '', '', ''),
(5, 'En proceso', 'Medias de compresión talla 2 (x2)', 'Encargo de un cliente.', '', 'Avisar al cliente cuando llegue'),
(6, 'Listo', '', 'Pedido de botiquín para una empresa.', '', 'Entregado');

INSERT INTO `usuarios` (`nombre`, `passwd`) VALUES
('demo', '$2y$10$72tyGfCqSqylskie0QA8ReyCDgOehy/7oxYxkO.Z/NnaP2rIqoC4G');
