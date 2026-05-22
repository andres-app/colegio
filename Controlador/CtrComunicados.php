<?php

declare(strict_types=1);

final class CtrComunicados
{
    public function index(): void
    {
        require_auth();
        view('modulos/comunicados/index', ['titulo' => 'Comunicados', 'modulo' => 'comunicados']);
    }
}
