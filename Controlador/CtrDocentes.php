<?php

declare(strict_types=1);

final class CtrDocentes
{
    public function index(): void
    {
        require_auth();
        view('modulos/docentes/index', ['titulo' => 'Docentes', 'modulo' => 'docentes']);
    }
}
