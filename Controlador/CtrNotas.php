<?php

declare(strict_types=1);

final class CtrNotas
{
    public function index(): void
    {
        require_auth();
        view('modulos/notas/index', ['titulo' => 'Notas', 'modulo' => 'notas']);
    }
}
