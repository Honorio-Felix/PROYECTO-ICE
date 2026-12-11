<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
admin_require_login();

$modulos = [
    ['nombre' => 'Categorías', 'detalle' => 'Organiza las áreas académicas.', 'icono' => '▦', 'ruta' => 'categorias'],
    ['nombre' => 'Modalidades', 'detalle' => 'Administra las modalidades de estudio.', 'icono' => '◫', 'ruta' => 'modalidades'],
    ['nombre' => 'Docentes', 'detalle' => 'Gestiona perfiles y especialidades.', 'icono' => '♙', 'ruta' => 'docentes'],
    ['nombre' => 'Programas', 'detalle' => 'Administra la oferta académica.', 'icono' => '▤', 'ruta' => 'programas'],
    ['nombre' => 'Módulos de programa', 'detalle' => 'Organiza el contenido curricular.', 'icono' => '☷', 'ruta' => 'modulos_programa'],
    ['nombre' => 'Prospectos', 'detalle' => 'Consulta a las personas interesadas.', 'icono' => '♧', 'ruta' => 'prospectos'],
    ['nombre' => 'Solicitudes', 'detalle' => 'Revisa las solicitudes recibidas.', 'icono' => '✉', 'ruta' => 'solicitudes'],
    ['nombre' => 'Matrículas', 'detalle' => 'Administra los registros de matrícula.', 'icono' => '✓', 'ruta' => 'matriculas'],
];
$flash = admin_take_flash();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel administrativo | ICE</title>
    <link href="../dist/output.css" rel="stylesheet">
</head>
<body class="min-h-screen bg-slate-50 text-ice-night">
    <div class="min-h-screen lg:grid lg:grid-cols-[260px_1fr]">
        <aside class="bg-ice-night px-5 py-6 text-white lg:min-h-screen">
            <a href="../src/index.html" class="flex items-center gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-ice-jade font-black text-lg">ICE</span>
                <span><strong class="block text-sm tracking-wide">ICE ADMIN</strong><small class="text-xs text-slate-400">Gestión institucional</small></span>
            </a>
            <div class="mt-10">
                <p class="mb-3 px-3 text-[11px] font-bold uppercase tracking-[0.18em] text-slate-500">Principal</p>
                <a href="index.php" class="flex items-center gap-3 rounded-xl bg-white/10 px-3 py-3 text-sm font-semibold text-white">
                    <span class="text-ice-jade">▦</span> Resumen general
                </a>
            </div>
            <div class="mt-8 border-t border-white/10 pt-6">
                <p class="px-3 text-[11px] font-bold uppercase tracking-[0.18em] text-slate-500">Administración</p>
                <p class="mt-3 px-3 text-xs leading-5 text-slate-400">Selecciona un módulo para gestionar su información.</p>
            </div>
            <div class="mt-10 hidden text-xs text-slate-500 lg:block">© <?= date('Y') ?> ICE</div>
        </aside>

        <main class="min-w-0">
            <header class="flex flex-col gap-4 border-b border-slate-200 bg-white px-6 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-9">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-ice-jade">Panel de control</p>
                    <h1 class="mt-1 text-2xl font-bold">Resumen general</h1>
                </div>
                <div class="flex items-center justify-between gap-4">
                    <div class="text-right">
                        <p class="text-sm font-semibold"><?= admin_e((string)$_SESSION['admin_nombre']) ?></p>
                        <p class="text-xs text-slate-500">Administrador</p>
                    </div>
                    <form action="logout.php" method="post">
                        <input type="hidden" name="csrf_token" value="<?= admin_e(admin_csrf_token()) ?>">
                        <button class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-ice-blue hover:text-ice-blue">Cerrar sesión</button>
                    </form>
                </div>
            </header>

            <div class="px-6 py-8 sm:px-9">
                <?php if ($flash): ?>
                    <div class="mb-6 rounded-xl border border-ice-jade/20 bg-ice-jade/10 px-4 py-3 text-sm text-ice-night"><?= admin_e($flash['message']) ?></div>
                <?php endif; ?>
                <section class="mb-8 rounded-2xl bg-gradient-to-r from-ice-night to-[#18316b] p-6 text-white sm:p-8">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-ice-jade">Instituto de Comercio Exterior</p>
                    <h2 class="mt-3 max-w-2xl text-2xl font-bold sm:text-3xl">Bienvenido al entorno de administración.</h2>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-300">Desde aquí podrás administrar la información académica y hacer seguimiento de los registros de ICE.</p>
                </section>

                <div class="mb-5 flex items-end justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold">Módulos del sistema</h2>
                        <p class="mt-1 text-sm text-slate-500">Gestiona los ocho módulos conectados a la API.</p>
                    </div>
                    <span class="rounded-full bg-ice-blue/10 px-3 py-1 text-xs font-bold text-ice-blue">08 módulos</span>
                </div>

                <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <?php foreach ($modulos as $modulo): ?>
                        <a href="modulo.php?m=<?= admin_e($modulo['ruta']) ?>" class="group block rounded-2xl border border-slate-200 bg-white p-5 transition hover:-translate-y-0.5 hover:border-ice-blue/40 hover:shadow-lg hover:shadow-ice-night/5">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-ice-blue/10 text-xl font-bold text-ice-blue transition group-hover:bg-ice-blue group-hover:text-white"><?= admin_e($modulo['icono']) ?></div>
                            <h3 class="mt-5 font-bold"><?= admin_e($modulo['nombre']) ?></h3>
                            <p class="mt-2 min-h-10 text-sm leading-5 text-slate-500"><?= admin_e($modulo['detalle']) ?></p>
                            <span class="mt-5 inline-flex items-center gap-2 text-xs font-bold text-ice-jade">Administrar <span aria-hidden="true">→</span></span>
                        </a>
                    <?php endforeach; ?>
                </section>
                <p class="mt-8 text-xs leading-5 text-slate-400">Los módulos utilizan los endpoints existentes y las validaciones de la API ICE.</p>
            </div>
        </main>
    </div>
</body>
</html>
