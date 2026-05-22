<?php

declare(strict_types=1);

final class CtrApoderados
{
    public function index(): void
    {
        require_auth();
        view('modulos/apoderados/index', ['titulo' => 'Apoderados', 'modulo' => 'apoderados']);
    }
}
