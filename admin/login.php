<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';

if (!empty($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'La sesión del formulario expiró. Actualiza la página e inténtalo nuevamente.';
    } else {
        $correo = trim((string)($_POST['correo'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || $password === '') {
            $error = 'Ingresa un correo válido y tu contraseña.';
        } else {
            try {
                $stmt = admin_db()->prepare(
                    'SELECT id_administrador, nombre, correo, password_hash, estado
                     FROM administradores WHERE correo = :correo LIMIT 1'
                );
                $stmt->execute(['correo' => $correo]);
                $admin = $stmt->fetch();

                if ($admin && (int)$admin['estado'] === 1 && password_verify($password, $admin['password_hash'])) {
                    session_regenerate_id(true);
                    $_SESSION['admin_id'] = (int)$admin['id_administrador'];
                    $_SESSION['admin_nombre'] = $admin['nombre'];
                    $_SESSION['admin_correo'] = $admin['correo'];
                    unset($_SESSION['admin_csrf']);
                    header('Location: index.php');
                    exit;
                }
                $error = 'No se pudo iniciar sesión. Verifica tus credenciales o consulta al administrador.';
            } catch (Throwable $e) {
                error_log('ICE admin login: ' . $e->getMessage());
                $error = 'No se pudo conectar con el servicio. Verifica la configuración e inténtalo nuevamente.';
            }
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Acceso administrativo | ICE</title>
    <link href="../dist/output.css" rel="stylesheet">
</head>
<body class="min-h-screen bg-slate-50 text-ice-night">
    <main class="min-h-screen grid lg:grid-cols-2">
        <section class="hidden lg:flex relative overflow-hidden bg-ice-night p-12 text-white flex-col justify-between">
            <div class="absolute -right-24 -top-24 h-96 w-96 rounded-full border-[48px] border-white/5"></div>
            <div class="absolute -bottom-40 -left-24 h-96 w-96 rounded-full bg-ice-blue/20 blur-3xl"></div>
            <a href="../src/index.html" class="relative z-10 inline-flex items-center gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-ice-jade font-black text-xl">ICE</span>
                <span class="text-sm font-semibold tracking-[0.18em]">INSTITUTO DE COMERCIO EXTERIOR</span>
            </a>
            <div class="relative z-10 max-w-xl">
                <p class="mb-4 text-sm font-bold uppercase tracking-[0.22em] text-ice-jade">Plataforma institucional</p>
                <h1 class="text-4xl font-bold leading-tight xl:text-5xl">Gestión académica y administrativa en un solo lugar.</h1>
                <p class="mt-6 max-w-lg text-base leading-7 text-slate-300">Administra programas, docentes, solicitudes y matrículas desde el entorno de gestión de ICE.</p>
                <div class="mt-9 h-1.5 w-20 rounded-full bg-ice-jade"></div>
            </div>
            <p class="relative z-10 text-xs text-slate-400">© <?= date('Y') ?> ICE · Instituto de Comercio Exterior</p>
        </section>

        <section class="flex items-center justify-center px-5 py-12 sm:px-10">
            <div class="w-full max-w-md">
                <a href="../src/index.html" class="mb-10 inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-ice-blue">
                    <span aria-hidden="true">←</span> Volver al sitio web
                </a>
                <div class="mb-8 lg:hidden">
                    <span class="inline-grid h-12 w-12 place-items-center rounded-xl bg-ice-blue text-lg font-black text-white">ICE</span>
                </div>
                <p class="text-sm font-bold uppercase tracking-[0.18em] text-ice-jade">Área restringida</p>
                <h2 class="mt-2 text-3xl font-bold tracking-tight">Acceso administrativo</h2>
                <p class="mt-3 text-sm leading-6 text-slate-500">Ingresa con las credenciales autorizadas para administrar la plataforma.</p>

                <?php if ($error !== ''): ?>
                    <div role="alert" class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"><?= admin_e($error) ?></div>
                <?php endif; ?>

                <form method="post" class="mt-8 space-y-5" autocomplete="on">
                    <input type="hidden" name="csrf_token" value="<?= admin_e(admin_csrf_token()) ?>">
                    <div>
                        <label for="correo" class="mb-2 block text-sm font-semibold">Correo electrónico</label>
                        <input id="correo" name="correo" type="email" required autocomplete="username"
                               value="<?= admin_e((string)($_POST['correo'] ?? '')) ?>"
                               class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-ice-blue focus:ring-4 focus:ring-ice-blue/10"
                               placeholder="admin@ice.edu.pe">
                    </div>
                    <div>
                        <label for="password" class="mb-2 block text-sm font-semibold">Contraseña</label>
                        <input id="password" name="password" type="password" required autocomplete="current-password"
                               class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-ice-blue focus:ring-4 focus:ring-ice-blue/10"
                               placeholder="Ingresa tu contraseña">
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-ice-blue px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-ice-blue/20 transition hover:bg-ice-night focus:outline-none focus:ring-4 focus:ring-ice-blue/20">
                        Ingresar al panel
                    </button>
                </form>
                <p class="mt-8 text-center text-xs leading-5 text-slate-400">Acceso exclusivo para personal autorizado de ICE.</p>
            </div>
        </section>
    </main>
</body>
</html>
