<?php

declare(strict_types=1);

final class CtrAuth
{
    public function login(): void
    {
        require_guest();
        view('auth/login', ['titulo' => 'Iniciar sesión'], 'empty');
    }

    public function authenticate(): void
    {
        require_guest();

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $_SESSION['_old']['email'] = $email;

        if ($email === '' || $password === '') {
            flash('error', 'Ingresa tu correo y contraseña.');
            redirect('login');
        }

        $user = MdAuth::buscarPorEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            flash('error', 'Credenciales incorrectas.');
            redirect('login');
        }

        if ($user['estado'] !== 'ACTIVO') {
            flash('error', 'El usuario se encuentra inactivo.');
            redirect('login');
        }

        Auth::login($user);
        MdAuth::registrarAcceso((int)$user['id'], 'LOGIN');
        unset($_SESSION['_old']);

        redirect('dashboard');
    }

    public function logout(): void
    {
        if (Auth::check()) {
            MdAuth::registrarAcceso((int)Auth::id(), 'LOGOUT');
        }

        Auth::logout();
        redirect('login');
    }
}
