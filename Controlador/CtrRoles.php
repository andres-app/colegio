<?php

declare(strict_types=1);

final class CtrRoles
{
    public function index(): void
    {
        require_auth();
        abort_if_cannot('roles');

        $roles = MdRoles::listar();

        view('modulos/roles/index', [
            'titulo' => 'Roles',
            'modulo' => 'roles',
            'roles' => $roles,
        ]);
    }
}
