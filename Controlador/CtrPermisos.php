<?php

declare(strict_types=1);

final class CtrPermisos
{
    public function index(): void
    {
        require_auth();
        abort_if_cannot('permisos');

        view('modulos/permisos/index', [
            'titulo' => 'Permisos',
            'modulo' => 'permisos',
        ]);
    }
}
