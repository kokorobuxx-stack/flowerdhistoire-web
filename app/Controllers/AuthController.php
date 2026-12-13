<?php

require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Middleware/AuthMiddleware.php';

class AuthController
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function showLogin(): void
    {
        AuthMiddleware::guestOnly();
        require __DIR__ . '/../../views/auth/login.php';
    }

    public function login(): void
    {
        AuthMiddleware::guestOnly();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('login');
        }

        if (!verify_csrf($_POST['csrf_token'] ?? '')) {
            set_flash('error', 'Sesi formulir tidak valid. Silakan coba lagi.');
            redirect('login');
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            set_flash('error', 'Username dan password wajib diisi.');
            redirect('login');
        }

        $user = $this->userModel->findByUsername($username);

        if (!$user) {
            set_flash('error', 'Username atau password salah.');
            redirect('login');
        }

        // Cek status lockout akun
        if (!empty($user['locked_until']) && strtotime($user['locked_until']) > time()) {
            $sisaMenit = ceil((strtotime($user['locked_until']) - time()) / 60);
            set_flash('error', "Akun terkunci sementara karena terlalu banyak percobaan gagal. Coba lagi dalam {$sisaMenit} menit.");
            redirect('login');
        }

        if (!password_verify($password, $user['password_hash'])) {
            $this->userModel->recordFailedAttempt((int) $user['id'], (int) $user['failed_attempts']);
            $sisa = max(0, 5 - ((int) $user['failed_attempts'] + 1));
            $pesan = $sisa > 0
                ? "Username atau password salah. Sisa percobaan: {$sisa}x."
                : "Terlalu banyak percobaan gagal. Akun dikunci selama 5 menit.";
            set_flash('error', $pesan);
            redirect('login');
        }

        // Login sukses: reset gagal login & regenerasi ID session (cegah Session Fixation)
        $this->userModel->resetFailedAttempts((int) $user['id']);
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id'       => (int) $user['id'],
            'name'     => $user['name'],
            'username' => $user['username'],
            'role'     => $user['role'],
        ];

        set_flash('success', 'Selamat datang kembali, ' . $user['name'] . '!');
        redirect('dashboard');
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        header('Location: index.php?route=login');
        exit;
    }
}