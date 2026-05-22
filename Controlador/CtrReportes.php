<?php

declare(strict_types=1);

final class CtrReportes
{
    public function index(): void
    {
        require_auth();
        view('modulos/reportes/index', ['titulo' => 'Reportes', 'modulo' => 'reportes']);
    }
}
