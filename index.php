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

$menu2 = $_GET['menu'] ?? 'index';

switch ($menu2) {
    case 'crear':
        $controller->crear();
        break;
    case 'eliminar':
        $id = $_GET['id'] ?? null;
        $controller->eliminar($id);
        break;
    case 'editar':
        $id = $_GET['id'] ?? null;
        $controller->editar($id);
        break;
    case 'editarbasedatos':
        $id = $_POST['id'] ?? null;
        $nombre = $_POST['nombre'] ?? null;
        $email = $_POST['email'] ?? null;
        $controller->EditarFila($id,$nombre,$email);
        break;
    default:
        $controller->index();
        break;
        
}

?>