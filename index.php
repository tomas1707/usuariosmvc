<?php
// index.php
require_once 'functions.php';
require_once 'config/database.php';
require_once 'controllers/UsuarioController.php';

// Pasamos la instancia de $pdo que ya creamos en config.php
$db = new Database();
$conexion = $db->getConnection();
//ar_dump($conexion);

$controller = new UsuarioController($conexion);

// Enrutamiento limpio

$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'crear':
        $controller->crear();
        break;
    case 'eliminar':
        $id = $_GET['id'] ?? null;
        $controller->borrar($id);
        break;
    case 'editar':
        $id = $_GET['id'] ?? null;
        $controller->editar($id);
        break;
    default:
        $controller->index();
        break;
}
