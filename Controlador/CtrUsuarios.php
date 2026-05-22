<?php

declare(strict_types=1);

final class CtrUsuarios
{
    public function index(): void
    {
        require_auth();
        abort_if_cannot('usuarios');

        $usuarios = MdUsuarios::listar();

        view('modulos/usuarios/index', [
            'titulo' => 'Usuarios',
            'modulo' => 'usuarios',
            'usuarios' => $usuarios,
        ]);
    }
}
