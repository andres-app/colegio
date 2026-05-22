<?php

declare(strict_types=1);

final class CtrAsistencia
{
    public function index(): void
    {
        require_auth();
        view('modulos/asistencia/index', ['titulo' => 'Asistencia', 'modulo' => 'asistencia']);
    }
}
