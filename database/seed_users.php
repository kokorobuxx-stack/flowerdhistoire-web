<?php

require_once __DIR__ . '/../config/database.php';

$pdo = Database::getConnection();

$demoUsers = [
    ['name' => 'Owner Flowerdhistoire', 'username' => 'admin', 'password' => 'admin123', 'role' => 'admin'],
    ['name' => 'Staf Kasir Florist', 'username' => 'staf', 'password' => 'staf123', 'role' => 'staf'],
];

$stmt = $pdo->prepare(
    'INSERT INTO users (name, username, password_hash, role)
     VALUES (:name, :username, :password_hash, :role)
     ON DUPLICATE KEY UPDATE name = VALUES(name), password_hash = VALUES(password_hash), role = VALUES(role)'
);

foreach ($demoUsers as $user) {
    $stmt->execute([
        ':name'          => $user['name'],
        ':username'      => $user['username'],
        ':password_hash' => password_hash($user['password'], PASSWORD_BCRYPT),
        ':role'          => $user['role'],
    ]);
}

echo "Akun demo siap: admin (admin123) & staf (staf123)\n";