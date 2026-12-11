<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';

if (empty($_SESSION['admin_id'])) {
    http_response_code(401);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['estado' => false, 'mensaje' => 'Sesión administrativa no válida.']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method !== 'GET') {
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!admin_verify_csrf($token)) {
        http_response_code(403);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['estado' => false, 'mensaje' => 'Token de seguridad no válido. Actualiza la página.']);
        exit;
    }
}

$routes = [
    'categorias' => 'categorias.php',
    'modalidades' => 'modalidades.php',
    'docentes' => 'docentes.php',
    'programas' => 'programas.php',
    'modulos_programa' => 'modulos_programa.php',
    'prospectos' => 'prospectos.php',
    'solicitudes' => 'solicitudes.php',
    'matriculas' => 'matriculas.php',
];

$module = $_GET['modulo'] ?? '';
if (!isset($routes[$module])) {
    http_response_code(400);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['estado' => false, 'mensaje' => 'Módulo no válido.']);
    exit;
}

if (!empty($_GET['id'])) {
    $_GET['id'] = (string)$_GET['id'];
} else {
    unset($_GET['id']);
}
require __DIR__ . '/../routers/' . $routes[$module];
