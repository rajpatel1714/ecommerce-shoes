<?php
$c = new mysqli('127.0.0.1', 'root', '', 'ecommerce_shoes');
if ($c->connect_error) {
    fwrite(STDERR, $c->connect_error . PHP_EOL);
    exit(1);
}

$c->set_charset('utf8mb4');

$users = [
    ['email' => 'rajp57244@gmail.com', 'password' => 'Raj@1714', 'name' => 'Raj Patel'],
    ['email' => 'anant2455@gmail.com', 'password' => 'Anant@2455', 'name' => 'Anant'],
];

foreach ($users as $u) {
    $hash = password_hash($u['password'], PASSWORD_BCRYPT);
    $stmt = $c->prepare('INSERT INTO users (name, email, password, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())');
    $stmt->bind_param('sss', $u['name'], $u['email'], $hash);
    $stmt->execute();
    $stmt->close();
}

$adminEmail = 'admin@example.com';
$adminPass = password_hash('admin123', PASSWORD_BCRYPT);

// Prefer admin_users table if it exists
$res = $c->query("SHOW TABLES LIKE 'admin_users'");
if ($res && $res->num_rows > 0) {
    $stmt = $c->prepare('INSERT INTO admin_users (name, email, password, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())');
    $name = 'Admin';
    $stmt->bind_param('sss', $name, $adminEmail, $adminPass);
    $stmt->execute();
    $stmt->close();
} else {
    // Fallback: insert into users with is_admin if column exists
    $colRes = $c->query("SHOW COLUMNS FROM users LIKE 'is_admin'");
    if ($colRes && $colRes->num_rows > 0) {
        $stmt = $c->prepare('INSERT INTO users (name, email, password, is_admin, created_at, updated_at) VALUES (?, ?, ?, 1, NOW(), NOW())');
        $name = 'Admin';
        $stmt->bind_param('sss', $name, $adminEmail, $adminPass);
        $stmt->execute();
        $stmt->close();
    } else {
        $stmt = $c->prepare('INSERT INTO users (name, email, password, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())');
        $name = 'Admin';
        $stmt->bind_param('sss', $name, $adminEmail, $adminPass);
        $stmt->execute();
        $stmt->close();
    }
}

echo "Users created." . PHP_EOL;
