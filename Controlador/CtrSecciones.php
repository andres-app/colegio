<?php

declare(strict_types=1);

final class CtrSecciones
{
    public function index(): void
    {
        require_auth();
        view('modulos/secciones/index', ['titulo' => 'Secciones', 'modulo' => 'secciones']);
    }
}
