<?php

declare(strict_types=1);

final class CtrPagos
{
    public function index(): void
    {
        require_auth();
        view('modulos/pagos/index', ['titulo' => 'Pagos', 'modulo' => 'pagos']);
    }
}
