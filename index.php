<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

session_name(SESSION_NAME);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/Core/Helpers.php';
require_once __DIR__ . '/Core/Response.php';
require_once __DIR__ . '/Core/Auth.php';
require_once __DIR__ . '/Core/Middleware.php';
require_once __DIR__ . '/Core/Router.php';

require_once __DIR__ . '/Modelo/Conexion.php';
require_once __DIR__ . '/Modelo/MdAuth.php';
require_once __DIR__ . '/Modelo/MdDashboard.php';
require_once __DIR__ . '/Modelo/MdUsuarios.php';
require_once __DIR__ . '/Modelo/MdRoles.php';
require_once __DIR__ . '/Modelo/MdPermisos.php';

require_once __DIR__ . '/Controlador/CtrAuth.php';
require_once __DIR__ . '/Controlador/CtrDashboard.php';
require_once __DIR__ . '/Controlador/CtrUsuarios.php';
require_once __DIR__ . '/Controlador/CtrRoles.php';
require_once __DIR__ . '/Controlador/CtrPermisos.php';

$router = new Router();

// Auth
$router->get('', [CtrDashboard::class, 'index']);
$router->get('login', [CtrAuth::class, 'login']);
$router->post('login', [CtrAuth::class, 'authenticate']);
$router->get('logout', [CtrAuth::class, 'logout']);

// Núcleo
$router->get('dashboard', [CtrDashboard::class, 'index']);
$router->get('usuarios', [CtrUsuarios::class, 'index']);
$router->get('roles', [CtrRoles::class, 'index']);
$router->get('permisos', [CtrPermisos::class, 'index']);

// Rutas placeholder de módulos iniciales. Todas pasan por sesión y permisos.
$modulePage = function (string $route, string $title, string $module): void {
    require_auth();
    abort_if_cannot($module);
    view('modulos/' . $route . '/index', ['titulo' => $title, 'modulo' => $module]);
};

$router->get('estudiantes', fn() => $modulePage('estudiantes', 'Estudiantes', 'estudiantes'));
$router->get('apoderados', fn() => $modulePage('apoderados', 'Apoderados', 'apoderados'));
$router->get('docentes', fn() => $modulePage('docentes', 'Docentes', 'docentes'));
$router->get('grados', fn() => $modulePage('grados', 'Grados', 'grados'));
$router->get('secciones', fn() => $modulePage('secciones', 'Secciones', 'secciones'));
$router->get('matricula', fn() => $modulePage('matricula', 'Matrícula', 'matricula'));
$router->get('asistencia', fn() => $modulePage('asistencia', 'Asistencia', 'asistencia'));
$router->get('notas', fn() => $modulePage('notas', 'Notas', 'notas'));
$router->get('comunicados', fn() => $modulePage('comunicados', 'Comunicados', 'comunicados'));
$router->get('pagos', fn() => $modulePage('pagos', 'Pagos', 'pagos'));
$router->get('reportes', fn() => $modulePage('reportes', 'Reportes', 'reportes'));
$router->get('configuracion', fn() => $modulePage('configuracion', 'Configuración', 'configuracion'));
$router->get('auditoria', fn() => $modulePage('auditoria', 'Auditoría', 'auditoria'));

$router->dispatch();
