<?php

declare(strict_types=1);

final class CtrMatricula
{
    public function index(): void
    {
        require_auth();
        view('modulos/matricula/index', ['titulo' => 'Matricula', 'modulo' => 'matricula']);
    }
}
