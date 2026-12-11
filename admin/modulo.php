<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
admin_require_login();

$modules = [
 'categorias' => ['title'=>'Categorías','description'=>'Organiza las áreas académicas.','id'=>'id_categoria','endpoint'=>'categorias','columns'=>['id_categoria'=>'ID','nombre'=>'Nombre','descripcion'=>'Descripción'],'fields'=>[
  ['name'=>'nombre','label'=>'Nombre','type'=>'text','required'=>true,'maxlength'=>100],
  ['name'=>'descripcion','label'=>'Descripción','type'=>'textarea','required'=>false,'maxlength'=>255]]],
 'modalidades' => ['title'=>'Modalidades','description'=>'Administra las modalidades de estudio.','id'=>'id_modalidad','endpoint'=>'modalidades','columns'=>['id_modalidad'=>'ID','nombre'=>'Nombre','descripcion'=>'Descripción'],'fields'=>[
  ['name'=>'nombre','label'=>'Nombre','type'=>'text','required'=>true,'maxlength'=>50],
  ['name'=>'descripcion','label'=>'Descripción','type'=>'textarea','required'=>false,'maxlength'=>255]]],
 'docentes' => ['title'=>'Docentes','description'=>'Gestiona perfiles y especialidades.','id'=>'id_docente','endpoint'=>'docentes','columns'=>['id_docente'=>'ID','nombres'=>'Nombres','apellidos'=>'Apellidos','especialidad'=>'Especialidad'],'fields'=>[
  ['name'=>'nombres','label'=>'Nombres','type'=>'text','required'=>true,'maxlength'=>100],
  ['name'=>'apellidos','label'=>'Apellidos','type'=>'text','required'=>true,'maxlength'=>100],
  ['name'=>'especialidad','label'=>'Especialidad','type'=>'text','required'=>true,'maxlength'=>150],
  ['name'=>'perfil_profesional','label'=>'Perfil profesional','type'=>'textarea','required'=>false]]],
 'programas' => ['title'=>'Programas','description'=>'Administra la oferta académica.','id'=>'id_programa','endpoint'=>'programas','columns'=>['id_programa'=>'ID','nombre'=>'Programa','categoria'=>'Categoría','modalidad'=>'Modalidad','docente'=>'Docente','fecha_inicio'=>'Inicio'],'fields'=>[
  ['name'=>'id_categoria','label'=>'ID de categoría','type'=>'number','required'=>true],
  ['name'=>'id_modalidad','label'=>'ID de modalidad','type'=>'number','required'=>true],
  ['name'=>'id_docente','label'=>'ID de docente','type'=>'number','required'=>true],
  ['name'=>'nombre','label'=>'Nombre del programa','type'=>'text','required'=>true,'maxlength'=>150],
  ['name'=>'descripcion','label'=>'Descripción','type'=>'textarea','required'=>false],
  ['name'=>'duracion_horas','label'=>'Duración (horas)','type'=>'number','required'=>true],
  ['name'=>'fecha_inicio','label'=>'Fecha de inicio','type'=>'date','required'=>true],
  ['name'=>'brochure','label'=>'Brochure (ruta o URL)','type'=>'text','required'=>false,'maxlength'=>255]]],
 'modulos_programa' => ['title'=>'Módulos de programa','description'=>'Organiza el contenido curricular.','id'=>'id_modulo','endpoint'=>'modulos_programa','columns'=>['id_modulo'=>'ID','programa'=>'Programa','nombre'=>'Módulo','orden'=>'Orden','horas'=>'Horas'],'fields'=>[
  ['name'=>'id_programa','label'=>'ID de programa','type'=>'number','required'=>true],
  ['name'=>'nombre','label'=>'Nombre del módulo','type'=>'text','required'=>true,'maxlength'=>150],
  ['name'=>'descripcion','label'=>'Descripción','type'=>'textarea','required'=>false],
  ['name'=>'orden','label'=>'Orden','type'=>'number','required'=>true],
  ['name'=>'horas','label'=>'Horas','type'=>'number','required'=>false]]],
 'prospectos' => ['title'=>'Prospectos','description'=>'Consulta y administra personas interesadas.','id'=>'id_prospecto','endpoint'=>'prospectos','columns'=>['id_prospecto'=>'ID','nombres_apellidos'=>'Nombre','correo'=>'Correo','telefono'=>'Teléfono','perfil'=>'Perfil'],'fields'=>[
  ['name'=>'nombres_apellidos','label'=>'Nombres y apellidos','type'=>'text','required'=>true,'maxlength'=>150],
  ['name'=>'correo','label'=>'Correo','type'=>'email','required'=>true,'maxlength'=>120],
  ['name'=>'telefono','label'=>'Teléfono','type'=>'text','required'=>true,'maxlength'=>20],
  ['name'=>'perfil','label'=>'Perfil','type'=>'text','required'=>true,'maxlength'=>50]]],
 'solicitudes' => ['title'=>'Solicitudes','description'=>'Revisa y actualiza las solicitudes recibidas.','id'=>'id_solicitud','endpoint'=>'solicitudes','columns'=>['id_solicitud'=>'ID','prospecto'=>'Prospecto','programa'=>'Programa','mensaje'=>'Mensaje','estado'=>'Estado'],'fields'=>[
  ['name'=>'id_prospecto','label'=>'ID de prospecto','type'=>'number','required'=>true],
  ['name'=>'id_programa','label'=>'ID de programa','type'=>'number','required'=>true],
  ['name'=>'mensaje','label'=>'Mensaje','type'=>'textarea','required'=>true],
  ['name'=>'estado','label'=>'Estado','type'=>'select','required'=>false,'options'=>['Pendiente','Atendida']]]],
 'matriculas' => ['title'=>'Matrículas','description'=>'Administra los registros de matrícula.','id'=>'id_matricula','endpoint'=>'matriculas','columns'=>['id_matricula'=>'ID','prospecto'=>'Prospecto','programa'=>'Programa','estado'=>'Estado','observaciones'=>'Observaciones'],'fields'=>[
  ['name'=>'id_prospecto','label'=>'ID de prospecto','type'=>'number','required'=>true],
  ['name'=>'id_programa','label'=>'ID de programa','type'=>'number','required'=>true],
  ['name'=>'estado','label'=>'Estado','type'=>'select','required'=>false,'options'=>['Registrada','Pendiente']],
  ['name'=>'observaciones','label'=>'Observaciones','type'=>'textarea','required'=>false]]],
];
$key = $_GET['m'] ?? '';
if (!isset($modules[$key])) { http_response_code(404); exit('Módulo no encontrado.'); }
$config = $modules[$key];
$config['csrf'] = admin_csrf_token();
$config['apiUrl'] = 'api.php';
?>
<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= admin_e($config['title']) ?> | ICE Admin</title><link href="../dist/output.css" rel="stylesheet"></head>
<body class="min-h-screen bg-slate-50 text-ice-night">
<div class="min-h-screen lg:grid lg:grid-cols-[250px_1fr]">
<aside class="bg-ice-night px-5 py-6 text-white"><a href="index.php" class="flex items-center gap-3"><span class="grid h-11 w-11 place-items-center rounded-xl bg-ice-jade font-black">ICE</span><span><b class="block text-sm">ICE ADMIN</b><small class="text-xs text-slate-400">Gestión institucional</small></span></a><a href="index.php" class="mt-10 block rounded-xl bg-white/10 px-3 py-3 text-sm">← Resumen general</a><form action="logout.php" method="post" class="mt-8"><input type="hidden" name="csrf_token" value="<?= admin_e(admin_csrf_token()) ?>"><button class="text-sm text-slate-300">Cerrar sesión</button></form></aside>
<main class="min-w-0">
<header class="border-b border-slate-200 bg-white px-6 py-5 sm:px-9"><p class="text-xs font-bold uppercase tracking-widest text-ice-jade">Administración</p><h1 class="mt-1 text-2xl font-bold"><?= admin_e($config['title']) ?></h1><p class="mt-1 text-sm text-slate-500"><?= admin_e($config['description']) ?></p></header>
<div class="px-5 py-7 sm:px-9">
<div id="notice" class="mb-5 hidden rounded-xl border px-4 py-3 text-sm" role="status"></div>
<div class="mb-5 flex flex-wrap items-center justify-between gap-3"><div><h2 class="font-bold">Registros</h2><p class="text-sm text-slate-500">Los cambios se guardan en la base de datos del sistema.</p></div><button id="newRecord" class="rounded-xl bg-ice-blue px-4 py-3 text-sm font-bold text-white hover:bg-ice-night">+ Nuevo registro</button></div>
<section id="editor" class="mb-6 hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><div class="mb-4 flex items-center justify-between"><h3 id="editorTitle" class="font-bold">Nuevo registro</h3><button id="closeEditor" class="text-sm text-slate-500">Cancelar</button></div><form id="recordForm" class="grid gap-4 sm:grid-cols-2"></form></section>
<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white"><div class="overflow-x-auto"><table class="min-w-full text-left text-sm"><thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr id="tableHead"></tr></thead><tbody id="tableBody" class="divide-y divide-slate-100"><tr><td class="p-5 text-slate-500">Cargando registros...</td></tr></tbody></table></div></section>
<p class="mt-4 text-xs text-slate-400">Si un registro está relacionado con otros datos, el sistema puede impedir su eliminación para conservar la integridad de la información.</p>
</div></main></div>
<script>window.ICE_ADMIN_CONFIG = <?= json_encode($config, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
<script src="admin.js" defer></script></body></html>
