PANEL ADMINISTRATIVO ICE

1. Mantén el archivo .env local en la raíz del proyecto. No lo subas a GitHub ni lo compartas.
2. Confirma que la base de datos activa en .env sea ice_comercio_exterior.
3. Si ya ejecutaste database/administradores.sql y creaste tu administrador, no repitas esos pasos.
4. En XAMPP inicia Apache y MySQL.
5. Abre http://localhost/PROYECTO-ICE/admin/login.php e inicia sesión.
6. Desde el resumen general ingresa a cualquiera de los ocho módulos.
7. Si modificas estilos o clases del panel, ejecuta npm run build desde la raíz del proyecto.

Los formularios del panel consumen los routers existentes mediante admin/api.php. Este punto de acceso exige sesión administrativa y token CSRF para operaciones que modifican datos. Los routers originales se mantienen sin cambios para no interrumpir los formularios públicos que puedan utilizarlos.
