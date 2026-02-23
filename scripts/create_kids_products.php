<?php
$c = new mysqli('127.0.0.1', 'root', '', 'ecommerce_shoes');
if ($c->connect_error) {
    fwrite(STDERR, $c->connect_error . PHP_EOL);
    exit(1);
}
$c->set_charset('utf8mb4');

function getId(mysqli $c, string $table, string $col, string $value): ?int {
    $stmt = $c->prepare("SELECT id FROM {$table} WHERE {$col} = ? LIMIT 1");
    $stmt->bind_param('s', $value);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    $stmt->close();
    return $row ? (int)$row['id'] : null;
}

$categories = [
    'kids-school-shoes' => getId($c, 'categories', 'slug', 'kids-school-shoes'),
    'kids-light-shoes' => getId($c, 'categories', 'slug', 'kids-light-shoes'),
    'kids-snickers' => getId($c, 'categories', 'slug', 'kids-snickers'),
];

foreach ($categories as $slug => $id) {
    if (!$id) {
        fwrite(STDERR, "Missing category: {$slug}\n");
        exit(1);
    }
}

$brands = [
    'nike' => getId($c, 'brands', 'slug', 'nike'),
    'adidas' => getId($c, 'brands', 'slug', 'adidas'),
    'puma' => getId($c, 'brands', 'slug', 'puma'),
    'reebok' => getId($c, 'brands', 'slug', 'reebok'),
    'bata' => getId($c, 'brands', 'slug', 'bata'),
    'fila' => getId($c, 'brands', 'slug', 'fila'),
];

foreach ($brands as $slug => $id) {
    if (!$id) {
        fwrite(STDERR, "Missing brand: {$slug}\n");
        exit(1);
    }
}

$products = [
    // Kids School shoes (3)
    [
        'name' => 'Bata SchoolMate Classic',
        'slug' => 'bata-schoolmate-classic',
        'desc' => 'Sturdy school shoes with cushioned footbed and durable outsole.',
        'price' => 1699.00,
        'brand' => 'bata',
        'cat' => 'kids-school-shoes',
        'colors' => ['Black', 'Brown', 'Navy'],
    ],
    [
        'name' => 'Adidas Kids Advantage School',
        'slug' => 'adidas-kids-advantage-school',
        'desc' => 'Easy-to-clean upper and grip sole for daily school use.',
        'price' => 1899.00,
        'brand' => 'adidas',
        'cat' => 'kids-school-shoes',
        'colors' => ['Black', 'White', 'Grey'],
    ],
    [
        'name' => 'Puma Junior Scholar Lace',
        'slug' => 'puma-junior-scholar-lace',
        'desc' => 'Comfortable lace-up school shoes with breathable lining.',
        'price' => 1799.00,
        'brand' => 'puma',
        'cat' => 'kids-school-shoes',
        'colors' => ['Black', 'Brown', 'Grey'],
    ],

    // Kids Light shoes (3)
    [
        'name' => 'Nike Kids Flex Runner',
        'slug' => 'nike-kids-flex-runner',
        'desc' => 'Lightweight slip-on with flexible sole for all-day play.',
        'price' => 1999.00,
        'brand' => 'nike',
        'cat' => 'kids-light-shoes',
        'colors' => ['Blue', 'Black', 'Red'],
    ],
    [
        'name' => 'Reebok Junior LiteStep',
        'slug' => 'reebok-junior-litestep',
        'desc' => 'Feather-light trainer with soft midsole for comfort.',
        'price' => 1899.00,
        'brand' => 'reebok',
        'cat' => 'kids-light-shoes',
        'colors' => ['Grey', 'Pink', 'Black'],
    ],
    [
        'name' => 'Fila Kids Airflow',
        'slug' => 'fila-kids-airflow',
        'desc' => 'Breathable mesh shoe with cushioned heel.',
        'price' => 1799.00,
        'brand' => 'fila',
        'cat' => 'kids-light-shoes',
        'colors' => ['Navy', 'Teal', 'Black'],
    ],

    // Kids Snickers (3)
    [
        'name' => 'Nike Court Legacy Kids',
        'slug' => 'nike-court-legacy-kids',
        'desc' => 'Classic low-top sneaker with durable rubber outsole.',
        'price' => 2199.00,
        'brand' => 'nike',
        'cat' => 'kids-snickers',
        'colors' => ['White', 'Black', 'Red'],
    ],
    [
        'name' => 'Adidas Grand Court Kids',
        'slug' => 'adidas-grand-court-kids',
        'desc' => 'Everyday sneaker with soft lining and sturdy build.',
        'price' => 2099.00,
        'brand' => 'adidas',
        'cat' => 'kids-snickers',
        'colors' => ['White', 'Pink', 'Navy'],
    ],
    [
        'name' => 'Puma Smash v2 Kids',
        'slug' => 'puma-smash-v2-kids',
        'desc' => 'Sporty sneaker with padded collar for comfort.',
        'price' => 1999.00,
        'brand' => 'puma',
        'cat' => 'kids-snickers',
        'colors' => ['Black', 'White', 'Blue'],
    ],
];

$sizes = ['1', '2', '3'];

foreach ($products as $p) {
    $brandId = $brands[$p['brand']];
    $catId = $categories[$p['cat']];

    $stmt = $c->prepare('INSERT INTO products (name, slug, description, base_price, image, stock, brand_id, category_id, is_active, created_at, updated_at) VALUES (?, ?, ?, ?, NULL, ?, ?, ?, 1, NOW(), NOW()) ON DUPLICATE KEY UPDATE name=VALUES(name), description=VALUES(description), base_price=VALUES(base_price), stock=VALUES(stock), brand_id=VALUES(brand_id), category_id=VALUES(category_id), updated_at=NOW()');
    $stock = 60;
    $stmt->bind_param('sssdiii', $p['name'], $p['slug'], $p['desc'], $p['price'], $stock, $brandId, $catId);
    $stmt->execute();
    $stmt->close();

    $productId = getId($c, 'products', 'slug', $p['slug']);
    if (!$productId) {
        continue;
    }

    $colorIndex = 0;
    foreach ($sizes as $size) {
        $color = $p['colors'][$colorIndex % count($p['colors'])];
        $sku = 'K' . $productId . $size . strtoupper(substr($color, 0, 1));
        $vstmt = $c->prepare('INSERT INTO product_variants (product_id, size, color, sku, additional_price, stock_quantity, created_at, updated_at) VALUES (?, ?, ?, ?, 0.00, 20, NOW(), NOW()) ON DUPLICATE KEY UPDATE color=VALUES(color), stock_quantity=VALUES(stock_quantity), updated_at=NOW()');
        $vstmt->bind_param('isss', $productId, $size, $color, $sku);
        $vstmt->execute();
        $vstmt->close();
        $colorIndex++;
    }
}

echo "Kids products and variants upserted." . PHP_EOL;
