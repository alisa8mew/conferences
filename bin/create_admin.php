<?php
// bin/create_admin.php – запуск: php bin/create_admin.php
declare(strict_types=1);

$c = require __DIR__ . '/../config/local.php';
$pdo = new PDO(
    "mysql:host={$c['host']};dbname={$c['name']};charset=utf8mb4",
    $c['user'], $c['pass'],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$stmt = $pdo->prepare(
    'INSERT INTO users (login, password_hash, full_name, phone, email, role_id)
     VALUES (:login, :hash, :name, :phone, :email, 2)
     ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash), role_id = 2'
);
$stmt->execute([
    'login' => 'Conf2027',
    'hash'  => password_hash('Demo77', PASSWORD_DEFAULT),
    'name'  => 'Администратор портала',
    'phone' => '8(000)000-00-00',
    'email' => 'admin@conferences.local',
]);
echo "Администратор создан\n";