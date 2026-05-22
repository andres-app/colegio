<?php

declare(strict_types=1);

final class CtrGrados
{
    public function index(): void
    {
        require_auth();
        view('modulos/grados/index', ['titulo' => 'Grados', 'modulo' => 'grados']);
    }
}
