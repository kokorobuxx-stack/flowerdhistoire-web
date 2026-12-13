<?php

class AuthMiddleware
{
    public static function check(): array
    {
        if (empty($_SESSION['user'])) {
            set_flash('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
            redirect('login');
        }
        return $_SESSION['user'];
    }

    public static function requireAdmin(): array
    {
        $user = self::check();
        if (($user['role'] ?? '') !== 'admin') {
            http_response_code(403);
            set_flash('error', 'Akses ditolak. Fitur ini hanya untuk peran Admin.');
            redirect('dashboard');
        }
        return $user;
    }

    public static function guestOnly(): void
    {
        if (!empty($_SESSION['user'])) {
            redirect('dashboard');
        }
    }
}