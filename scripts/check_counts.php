<?php
$c = new mysqli('127.0.0.1', 'root', '', 'ecommerce_shoes');
if ($c->connect_error) {
    fwrite(STDERR, $c->connect_error . PHP_EOL);
    exit(1);
}

$tables = [
    'users',
    'products',
    'categories',
    'product_images',
    'product_variants',
    'orders',
];

foreach ($tables as $t) {
    $r = $c->query('SELECT COUNT(*) c FROM ' . $t);
    $row = $r ? $r->fetch_assoc() : ['c' => 'err'];
    echo $t . "\t" . $row['c'] . PHP_EOL;
}
