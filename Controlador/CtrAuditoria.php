<?php

declare(strict_types=1);

final class CtrAuditoria
{
    public function index(): void
    {
        require_auth();
        view('modulos/auditoria/index', ['titulo' => 'Auditoria', 'modulo' => 'auditoria']);
    }
}
