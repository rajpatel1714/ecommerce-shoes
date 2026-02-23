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
    'women-running' => getId($c, 'categories', 'slug', 'women-running'),
    'women-hills' => getId($c, 'categories', 'slug', 'women-hills'),
    'women-party-functions' => getId($c, 'categories', 'slug', 'women-party-functions'),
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
    'new-balance' => getId($c, 'brands', 'slug', 'new-balance'),
    'reebok' => getId($c, 'brands', 'slug', 'reebok'),
    'fila' => getId($c, 'brands', 'slug', 'fila'),
];

foreach ($brands as $slug => $id) {
    if (!$id) {
        fwrite(STDERR, "Missing brand: {$slug}\n");
        exit(1);
    }
}

$products = [
    // Women Running (3)
    [
        'name' => 'Nike React Infinity Run Flyknit 3',
        'slug' => 'nike-react-infinity-run-flyknit-3-w',
        'desc' => 'Cushioned trainer with breathable knit and smooth heel-to-toe transition.',
        'price' => 3599.00,
        'brand' => 'nike',
        'cat' => 'women-running',
        'colors' => ['White', 'Pink', 'Black'],
    ],
    [
        'name' => 'Adidas Ultraboost Light',
        'slug' => 'adidas-ultraboost-light-w',
        'desc' => 'Energy-returning midsole with lightweight upper for daily runs.',
        'price' => 4299.00,
        'brand' => 'adidas',
        'cat' => 'women-running',
        'colors' => ['Black', 'Blue', 'Lavender'],
    ],
    [
        'name' => 'New Balance Fresh Foam 1080v13',
        'slug' => 'new-balance-fresh-foam-1080v13-w',
        'desc' => 'Plush cushioning and stable ride for long-distance comfort.',
        'price' => 3799.00,
        'brand' => 'new-balance',
        'cat' => 'women-running',
        'colors' => ['Grey', 'Mint', 'Black'],
    ],

    // Women Hills (3)
    [
        'name' => 'Puma Elevate Block Heel',
        'slug' => 'puma-elevate-block-heel',
        'desc' => 'Comfortable block heel with soft insole for all-day wear.',
        'price' => 1999.00,
        'brand' => 'puma',
        'cat' => 'women-hills',
        'colors' => ['Black', 'Nude', 'Maroon'],
    ],
    [
        'name' => 'Reebok Grace Ankle Heels',
        'slug' => 'reebok-grace-ankle-heels',
        'desc' => 'Elegant ankle-strap heels with cushioned footbed.',
        'price' => 2199.00,
        'brand' => 'reebok',
        'cat' => 'women-hills',
        'colors' => ['Beige', 'Black', 'Gold'],
    ],
    [
        'name' => 'Fila Satin Stiletto',
        'slug' => 'fila-satin-stiletto',
        'desc' => 'Classic stiletto silhouette with satin finish.',
        'price' => 2499.00,
        'brand' => 'fila',
        'cat' => 'women-hills',
        'colors' => ['Red', 'Black', 'Silver'],
    ],

    // Women Party/Functions (3)
    [
        'name' => 'Nike Court Royale Luxe',
        'slug' => 'nike-court-royale-luxe-w',
        'desc' => 'Minimal leather sneaker for parties and functions.',
        'price' => 2999.00,
        'brand' => 'nike',
        'cat' => 'women-party-functions',
        'colors' => ['White', 'Black', 'Rose Gold'],
    ],
    [
        'name' => 'Adidas Gazelle Glow',
        'slug' => 'adidas-gazelle-glow-w',
        'desc' => 'Soft suede upper with subtle shine for evening wear.',
        'price' => 3199.00,
        'brand' => 'adidas',
        'cat' => 'women-party-functions',
        'colors' => ['Navy', 'Pink', 'Black'],
    ],
    [
        'name' => 'Puma Suede Classic Pearl',
        'slug' => 'puma-suede-classic-pearl-w',
        'desc' => 'Velvety suede with pearly accents for festive looks.',
        'price' => 2899.00,
        'brand' => 'puma',
        'cat' => 'women-party-functions',
        'colors' => ['Black', 'Peach', 'White'],
    ],
];

$sizes = ['5', '6', '7'];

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
        $sku = 'W' . $productId . $size . strtoupper(substr($color, 0, 1));
        $vstmt = $c->prepare('INSERT INTO product_variants (product_id, size, color, sku, additional_price, stock_quantity, created_at, updated_at) VALUES (?, ?, ?, ?, 0.00, 20, NOW(), NOW()) ON DUPLICATE KEY UPDATE color=VALUES(color), stock_quantity=VALUES(stock_quantity), updated_at=NOW()');
        $vstmt->bind_param('isss', $productId, $size, $color, $sku);
        $vstmt->execute();
        $vstmt->close();
        $colorIndex++;
    }
}

echo "Women products and variants upserted." . PHP_EOL;
