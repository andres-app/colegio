<?php

declare(strict_types=1);

final class CtrEstudiantes
{
    public function index(): void
    {
        require_auth();
        view('modulos/estudiantes/index', ['titulo' => 'Estudiantes', 'modulo' => 'estudiantes']);
    }
}
