<?php

declare(strict_types=1);

final class MdAuth
{
    public static function buscarPorEmail(string $email): ?array
    {
        $pdo = Conexion::conectar();

        $sql = "SELECT u.id, u.nombre, u.email, u.password, u.estado, u.rol_id,
                       r.codigo AS rol_codigo, r.nombre AS rol_nombre
                FROM usuarios u
                INNER JOIN roles r ON r.id = u.rol_id
                WHERE u.email = :email
                LIMIT 1";

        $stmt = $pdo->prepare($sql);
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        return $user ?: null;
    }

    public static function registrarAcceso(int $usuarioId, string $evento): void
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("INSERT INTO sesiones_log (usuario_id, evento, ip, user_agent) VALUES (:usuario_id, :evento, :ip, :user_agent)");
        $stmt->execute([
            'usuario_id' => $usuarioId,
            'evento' => $evento,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 250),
        ]);
    }
}
