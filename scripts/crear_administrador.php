<?php
// Ejecutar únicamente desde la terminal: php scripts/crear_administrador.php
// No exponer este archivo mediante una ruta web.
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Este asistente solo puede ejecutarse desde la terminal.\n");
}

require_once __DIR__ . '/../config/Conexion.php';

function leer(string $mensaje): string {
    fwrite(STDOUT, $mensaje);
    return trim((string)fgets(STDIN));
}

$nombre = leer("Nombre del administrador: ");
$correo = leer("Correo electrónico: ");
$password = leer("Contraseña (mínimo 12 caracteres): ");

if ($nombre === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($password) < 12) {
    fwrite(STDERR, "Datos inválidos. Verifica nombre, correo y longitud de contraseña.\n");
    exit(1);
}

try {
    $pdo = (new Conexion())->conectar();
    $stmt = $pdo->prepare(
        'INSERT INTO administradores (nombre, correo, password_hash) VALUES (:nombre, :correo, :hash)'
    );
    $stmt->execute([
        'nombre' => $nombre,
        'correo' => $correo,
        'hash' => password_hash($password, PASSWORD_DEFAULT),
    ]);
    fwrite(STDOUT, "Administrador creado correctamente.\n");
} catch (PDOException $e) {
    fwrite(STDERR, "No se pudo crear el administrador. Verifica si el correo ya existe y revisa la conexión.\n");
    error_log('ICE crear administrador: ' . $e->getMessage());
    exit(1);
}
