<?php

declare(strict_types=1);

final class MdPermisos
{
    public static function usuarioTienePermiso(int $rolId, string $moduloCodigo, string $accion = 'can_view'): bool
    {
        $accionesPermitidas = ['can_view', 'can_create', 'can_edit', 'can_delete', 'can_export', 'can_approve'];
        if (!in_array($accion, $accionesPermitidas, true)) {
            return false;
        }

        try {
            $pdo = Conexion::conectar();
            $sql = "SELECT p.$accion AS permitido
                    FROM permisos p
                    INNER JOIN modulos m ON m.id = p.modulo_id
                    WHERE p.rol_id = :rol_id AND m.codigo = :modulo
                    LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'rol_id' => $rolId,
                'modulo' => $moduloCodigo,
            ]);
            $row = $stmt->fetch();
            return (bool)($row['permitido'] ?? false);
        } catch (Throwable $e) {
            return false;
        }
    }
}
