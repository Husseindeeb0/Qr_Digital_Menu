<?php

require_once __DIR__ . '/../config/database.php';

$name = "Administrator";
$email = "admin@gmail.com";
$password = password_hash("admin123", PASSWORD_DEFAULT);

$stmt = $pdo->prepare("SELECT id FROM admins WHERE email = ?");
$stmt->execute([$email]);

if ($stmt->fetch()) {
    exit("Admin already exists.\n");
}

$stmt = $pdo->prepare("
    INSERT INTO admins (name, email, password)
    VALUES (?, ?, ?)
");

$stmt->execute([
    $name,
    $email,
    $password,
]);

echo "Admin created successfully.\n";