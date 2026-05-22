<?php

declare(strict_types=1);

final class CtrDashboard
{
    public function index(): void
    {
        require_auth();
        abort_if_cannot('dashboard');

        $resumen = MdDashboard::resumenInicial();

        view('modulos/dashboard', [
            'titulo' => 'Dashboard',
            'modulo' => 'dashboard',
            'resumen' => $resumen,
        ]);
    }
}
