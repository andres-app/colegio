<?php

declare(strict_types=1);

final class MdUsuarios
{
    public static function listar(int $limit = 20, int $offset = 0): array
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("SELECT u.id, u.nombre, u.email, u.estado, r.nombre AS rol
                               FROM usuarios u
                               INNER JOIN roles r ON r.id = u.rol_id
                               ORDER BY u.id DESC
                               LIMIT :limit OFFSET :offset");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
