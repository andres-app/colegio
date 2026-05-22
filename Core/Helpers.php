<?php

declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    $base = rtrim(BASE_URL, '/');
    $path = ltrim($path, '/');
    return $base . '/' . $path;
}

function asset(string $path): string
{
    return url('public/' . ltrim($path, '/'));
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function view(string $view, array $data = [], string $layout = 'app'): void
{
    extract($data, EXTR_SKIP);

    $viewFile = ROOT_PATH . '/Vista/' . trim($view, '/') . '.php';

    if (!is_file($viewFile)) {
        http_response_code(500);
        echo 'Vista no encontrada: ' . e($view);
        exit;
    }

    if ($layout === 'empty') {
        require ROOT_PATH . '/Vista/layout/empty.php';
        return;
    }

    require ROOT_PATH . '/Vista/layout/app.php';
}

function current_path(): string
{
    return trim($_GET['url'] ?? '', '/');
}

function is_active(string $path): string
{
    return current_path() === trim($path, '/') ? 'is-active' : '';
}

function old(string $key, string $default = ''): string
{
    return $_SESSION['_old'][$key] ?? $default;
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }

    $value = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $value;
}
