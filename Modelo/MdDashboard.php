<?php

declare(strict_types=1);

final class MdDashboard
{
    public static function resumenInicial(): array
    {
        return [
            'estudiantes' => self::countTable('estudiantes'),
            'docentes' => self::countTable('docentes'),
            'usuarios' => self::countTable('usuarios'),
            'modulos' => self::countTable('modulos'),
        ];
    }

    private static function countTable(string $table): int
    {
        try {
            $pdo = Conexion::conectar();
            $stmt = $pdo->query("SELECT COUNT(*) AS total FROM {$table}");
            return (int)($stmt->fetch()['total'] ?? 0);
        } catch (Throwable $e) {
            return 0;
        }
    }
}
