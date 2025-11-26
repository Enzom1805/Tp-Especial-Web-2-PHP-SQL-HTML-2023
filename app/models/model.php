<?php
  require_once './config.php';
    class Model {
        protected $db;

        function __construct() {
            $this->db = new PDO('mysql:host='. MYSQL_HOST .';dbname='. MYSQL_DB .';charset=utf8', MYSQL_USER, MYSQL_PASS);
            $this->deploy();
        }

        function deploy() {
            $query = $this->db->query('SHOW TABLES');
            $tables = $query->fetchAll();
            if(count($tables)==0) {
              // Si no hay crearlas
              $sql =<<<'END'
              -- Estructura de tabla para la tabla `categoria`
              --
              
              CREATE TABLE `categoria` (
                `CategoriaID` int(11) NOT NULL,
                `Nombre` varchar(255) NOT NULL
              ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
              
              --
              -- Volcado de datos para la tabla `categoria`
              --
              
              INSERT INTO `categoria` (`CategoriaID`, `Nombre`) VALUES
              (1, 'Remeras y Camisas'),
              (2, 'Pantalones y Jeans'),
              (3, 'Abrigos'),
              (4, 'Calzado'),
              (5, 'Accesorios');
              
              -- --------------------------------------------------------
              
              --
              -- Estructura de tabla para la tabla `producto`
              --
              
              CREATE TABLE `producto` (
                `ProductoID` int(11) NOT NULL,
                `Nombre` varchar(255) NOT NULL,
                `Descripcion` text DEFAULT NULL,
                `Precio` decimal(10,2) NOT NULL,
                `CategoriaID` int(11) DEFAULT NULL
              ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
              
              --
              -- Volcado de datos para la tabla `producto`
              --
              
              INSERT INTO `producto` (`ProductoID`, `Nombre`, `Descripcion`, `Precio`, `CategoriaID`) VALUES
              (1, 'Camisa de Lino', 'Blanca, manga larga, talle M', 25000.00, 1),
              (2, 'Remera Básica', 'Algodón negro, talle L', 12000.00, 1),
              (3, 'Jean Mom', 'Azul claro, talle 42', 32000.00, 2),
              (4, 'Pantalón Cargo', 'Verde militar, talle 40', 35000.00, 2),
              (5, 'Campera de Jean', 'Clásica, azul oscuro, talle M', 45000.00, 3),
              (6, 'Buzo con Capucha', 'Gris melange, frizado, talle L', 28000.00, 3),
              (7, 'Zapatillas Urbanas', 'Cuero sintético blanco, talle 41', 55000.00, 4),
              (8, 'Borcegos de Cuero', 'Negro, con plataforma, talle 38', 62000.00, 4),
              (9, 'Mochila Urbana', 'Tela reforzada, color negro', 21000.00, 5),
              (10, 'Gorro de Lana', 'Color crudo, tejido grueso', 9500.00, 5);
              
              -- --------------------------------------------------------
              
              --
              -- Estructura de tabla para la tabla `usuarios`
              --
              
              CREATE TABLE `usuarios` (
                `id` int(11) NOT NULL,
                `usuario` varchar(255) NOT NULL,
                `password` varchar(255) NOT NULL
              ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
              
              --
              -- Volcado de datos para la tabla `usuarios`
              --
              
              INSERT INTO `usuarios` (`id`, `usuario`, `password`) VALUES
              (1, 'annitaknell@hotmail.com', 'zsxvbbfd'),
              (5, 'anna', '1234567'),
              (6, 'admin', 'admin'),
              (7, 'webadmin', '$2y$10$meOJ2PSOLv1iU1lnr2U7yu0BQXWzBG/N3XN8kQAAc0cW4tFyajU/G');
              
              --
              -- Índices para tablas volcadas
              --
              
              --
              -- Indices de la tabla `categoria`
              --
              ALTER TABLE `categoria`
                ADD PRIMARY KEY (`CategoriaID`);
              
              --
              -- Indices de la tabla `producto`
              --
              ALTER TABLE `producto`
                ADD PRIMARY KEY (`ProductoID`),
                ADD KEY `CategoriaID` (`CategoriaID`);
              
              --
              -- Indices de la tabla `usuarios`
              --
              ALTER TABLE `usuarios`
                ADD PRIMARY KEY (`id`),
                ADD UNIQUE KEY `email` (`usuario`);
              
              --
              -- AUTO_INCREMENT de las tablas volcadas
              --
              
              --
              -- AUTO_INCREMENT de la tabla `categoria`
              --
              ALTER TABLE `categoria`
                MODIFY `CategoriaID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
              
              --
              -- AUTO_INCREMENT de la tabla `producto`
              --
              ALTER TABLE `producto`
                MODIFY `ProductoID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
              
              --
              -- AUTO_INCREMENT de la tabla `usuarios`
              --
              ALTER TABLE `usuarios`
                MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
              
              --
              -- Restricciones para tablas volcadas
              --
              
              --
              -- Filtros para la tabla `producto`
              --
              ALTER TABLE `producto`
                ADD CONSTRAINT `producto_ibfk_1` FOREIGN KEY (`CategoriaID`) REFERENCES `categoria` (`CategoriaID`) ON DELETE CASCADE;
              COMMIT;
              
            END;
            $this->db->query($sql);
        }
    }
  }