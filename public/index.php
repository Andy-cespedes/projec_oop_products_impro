<?php

/**
 * MODELO MVC
 * es una ruta index.php ruta para el controlador  de productos
 * Products Controller
 * 
 * Controlador que maneja la lógica de listado de productos.
 * Obtiene los datos del repositorio y los pasa a la vista.
 * 
 */
//hacemnos inluimos fisicamente los archivos que se necesitan
require_once __DIR__ . '/../src/config/config_products.php';
require_once __DIR__ . '/../src/database/db.class.php';
require_once __DIR__ . '/../src/models/product.class.php';
require_once __DIR__ . '/../src/models/productRepository.class.php';
require_once __DIR__ . '/../src/controllers/product_controller.php';

//include_once "controllers/product_controller.php";



?>