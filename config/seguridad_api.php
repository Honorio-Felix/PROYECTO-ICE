<?php
declare(strict_types=1);

/**
 * Protección común de los endpoints REST.
 * - Los catálogos públicos pueden consultarse mediante GET.
 * - Prospectos y solicitudes aceptan POST público para formularios de contacto.
 * - Toda lectura de datos personales y toda modificación administrativa requiere sesión.
 * - Las modificaciones con sesión requieren token CSRF.
 */

$apiMetodo = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$apiArchivo = basename($_SERVER['SCRIPT_NAME'] ?? '');
$apiPublicoPost = $apiMetodo === 'POST'
    && in_array($apiArchivo, ['prospectos.php', 'solicitudes.php'], true);
$apiDatosSensibles = in_array($apiArchivo, ['prospectos.php', 'solicitudes.php', 'matriculas.php'], true);
$apiRequiereSesion = in_array($apiMetodo, ['PUT', 'PATCH', 'DELETE'], true)
    || ($apiMetodo === 'POST' && !$apiPublicoPost)
    || ($apiMetodo === 'GET' && $apiDatosSensibles);

if ($apiRequiereSesion) {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        session_set_cookie_params([
            'httponly' => true,
            'secure' => $https,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    if (empty($_SESSION['admin_id'])) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'estado' => false,
            'mensaje' => 'Acceso no autorizado. Inicia sesión como administrador.'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if (in_array($apiMetodo, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        $tokenSesion = $_SESSION['admin_csrf'] ?? '';
        if (!is_string($token) || !is_string($tokenSesion) || $tokenSesion === '' || !hash_equals($tokenSesion, $token)) {
            http_response_code(403);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'estado' => false,
                'mensaje' => 'Token de seguridad no válido. Actualiza la página.'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
    }
}
