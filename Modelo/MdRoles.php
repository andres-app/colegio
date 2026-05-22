<?php

declare(strict_types=1);

final class MdRoles
{
    public static function listar(): array
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->query("SELECT id, codigo, nombre, descripcion, estado FROM roles ORDER BY id ASC");
        return $stmt->fetchAll();
    }
}
