<?php

declare(strict_types=1);

function require_auth(): void
{
    if (!Auth::check()) {
        redirect('login');
    }
}

function require_guest(): void
{
    if (Auth::check()) {
        redirect('dashboard');
    }
}

function can_access(string $modulo, string $accion = 'can_view'): bool
{
    $user = Auth::user();

    if (!$user) {
        return false;
    }

    if (($user['rol_codigo'] ?? '') === 'superadmin') {
        return true;
    }

    // Base simple para la primera fase.
    // Luego se puede optimizar cargando permisos en sesión o consultando MdPermisos.
    return MdPermisos::usuarioTienePermiso((int)$user['rol_id'], $modulo, $accion);
}

function abort_if_cannot(string $modulo, string $accion = 'can_view'): void
{
    if (!can_access($modulo, $accion)) {
        http_response_code(403);
        view('errores/403', ['titulo' => 'Acceso restringido'], 'empty');
        exit;
    }
}
