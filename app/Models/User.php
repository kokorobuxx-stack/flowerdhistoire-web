<?php

require_once __DIR__ . '/../../config/database.php';

class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function findByUsername(string $username): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE username = :username LIMIT 1');
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function recordFailedAttempt(int $userId, int $currentAttempts): void
    {
        $attempts = $currentAttempts + 1;
        $lockedUntil = null;

        // Kunci akun selama 5 menit jika salah password 5 kali berturut-turut
        if ($attempts >= 5) {
            $lockedUntil = date('Y-m-d H:i:s', strtotime('+5 minutes'));
        }

        $stmt = $this->db->prepare(
            'UPDATE users SET failed_attempts = :attempts, locked_until = :locked_until WHERE id = :id'
        );
        $stmt->execute([
            ':attempts'     => $attempts,
            ':locked_until' => $lockedUntil,
            ':id'           => $userId,
        ]);
    }

    public function resetFailedAttempts(int $userId): void
    {
        $stmt = $this->db->prepare(
            'UPDATE users SET failed_attempts = 0, locked_until = NULL WHERE id = :id'
        );
        $stmt->execute([':id' => $userId]);
    }
}