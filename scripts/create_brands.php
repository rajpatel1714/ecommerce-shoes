<?php
$c = new mysqli('127.0.0.1', 'root', '', 'ecommerce_shoes');
if ($c->connect_error) {
    fwrite(STDERR, $c->connect_error . PHP_EOL);
    exit(1);
}

$brands = [
    ['name' => 'Nike', 'slug' => 'nike'],
    ['name' => 'Air', 'slug' => 'air'],
    ['name' => 'New Balance', 'slug' => 'new-balance'],
    ['name' => 'Campus', 'slug' => 'campus'],
    ['name' => 'Puma', 'slug' => 'puma'],
    ['name' => 'Adidas', 'slug' => 'adidas'],
    ['name' => 'Reebok', 'slug' => 'reebok'],
    ['name' => 'Bata', 'slug' => 'bata'],
    ['name' => 'Fila', 'slug' => 'fila'],
];

$stmt = $c->prepare('INSERT INTO brands (name, slug, created_at, updated_at) VALUES (?, ?, NOW(), NOW()) ON DUPLICATE KEY UPDATE name=VALUES(name), updated_at=NOW()');
foreach ($brands as $brand) {
    $stmt->bind_param('ss', $brand['name'], $brand['slug']);
    $stmt->execute();
}
$stmt->close();

echo "Brands upserted." . PHP_EOL;
