<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/Repository/UserRepository.php';
require_once __DIR__ . '/../src/Service/UserService.php';
require_once __DIR__ . '/../src/Controller/UserController.php';

/**
 * Punto de entrada principal de la API.
 */

// Crear conexión
$database = new Database();
$conn = $database->getConnection();

// Inyección de dependencias
$repository = new UserRepository($conn);
$service = new UserService($repository);
$controller = new UserController($service);

// Obtener método y posible ID
$method = $_SERVER["REQUEST_METHOD"];
$id = $_GET["id"] ?? null;

$controller->handleRequest($method, $id);
