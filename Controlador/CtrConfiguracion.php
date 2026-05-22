<?php

declare(strict_types=1);

final class CtrConfiguracion
{
    public function index(): void
    {
        require_auth();
        view('modulos/configuracion/index', ['titulo' => 'Configuracion', 'modulo' => 'configuracion']);
    }
}
