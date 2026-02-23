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
    'men-sports' => getId($c, 'categories', 'slug', 'men-sports'),
    'men-rajasthani' => getId($c, 'categories', 'slug', 'men-rajasthani'),
    'men-party-weding' => getId($c, 'categories', 'slug', 'men-party-weding'),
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
    'campus' => getId($c, 'brands', 'slug', 'campus'),
];

foreach ($brands as $slug => $id) {
    if (!$id) {
        fwrite(STDERR, "Missing brand: {$slug}\n");
        exit(1);
    }
}

$products = [
    // Men Sports (3)
    [
        'name' => 'Nike Air Zoom Rival Run 3',
        'slug' => 'nike-air-zoom-rival-run-3',
        'desc' => 'Responsive cushioning with breathable mesh upper for daily training and short sprints.',
        'price' => 1899.00,
        'brand' => 'nike',
        'cat' => 'men-sports',
        'colors' => ['Black', 'White', 'Blue'],
    ],
    [
        'name' => 'Adidas Duramo SL 2.0',
        'slug' => 'adidas-duramo-sl-2-0',
        'desc' => 'Lightweight running shoe with durable rubber outsole for gym and track workouts.',
        'price' => 2199.00,
        'brand' => 'adidas',
        'cat' => 'men-sports',
        'colors' => ['Black', 'Grey', 'Navy'],
    ],
    [
        'name' => 'Puma Flyer Runner Pro',
        'slug' => 'puma-flyer-runner-pro',
        'desc' => 'Soft EVA midsole and knit upper for smooth strides and long-lasting comfort.',
        'price' => 1999.00,
        'brand' => 'puma',
        'cat' => 'men-sports',
        'colors' => ['Black', 'White', 'Red'],
    ],

    // Men Rajasthani (3)
    [
        'name' => 'Campus Jodhpur Heritage Loafer',
        'slug' => 'campus-jodhpur-heritage-loafer',
        'desc' => 'Classic stitched loafer inspired by Rajasthani style with a cushioned insole.',
        'price' => 2599.00,
        'brand' => 'campus',
        'cat' => 'men-rajasthani',
        'colors' => ['Brown', 'Tan', 'Black'],
    ],
    [
        'name' => 'Reebok Rajwadi Comfort Moc',
        'slug' => 'reebok-rajwadi-comfort-moc',
        'desc' => 'Elegant mocassin with soft lining and flexible sole for festive wear.',
        'price' => 2799.00,
        'brand' => 'reebok',
        'cat' => 'men-rajasthani',
        'colors' => ['Maroon', 'Black', 'Gold'],
    ],
    [
        'name' => 'New Balance Ethnic Walk Classic',
        'slug' => 'new-balance-ethnic-walk-classic',
        'desc' => 'Premium faux-leather upper with traditional silhouette and modern comfort.',
        'price' => 2999.00,
        'brand' => 'new-balance',
        'cat' => 'men-rajasthani',
        'colors' => ['Brown', 'Olive', 'Black'],
    ],

    // Men Party/Wedding (3)
    [
        'name' => 'Nike Court Royale Premium',
        'slug' => 'nike-court-royale-premium',
        'desc' => 'Clean leather finish with subtle shine for formal and party occasions.',
        'price' => 3499.00,
        'brand' => 'nike',
        'cat' => 'men-party-weding',
        'colors' => ['White', 'Black', 'Tan'],
    ],
    [
        'name' => 'Adidas Stan Smith Luxe',
        'slug' => 'adidas-stan-smith-luxe',
        'desc' => 'Iconic low-top with premium leather and minimal look for weddings and events.',
        'price' => 3999.00,
        'brand' => 'adidas',
        'cat' => 'men-party-weding',
        'colors' => ['White', 'Black', 'Green'],
    ],
    [
        'name' => 'Puma Suede Classic Party',
        'slug' => 'puma-suede-classic-party',
        'desc' => 'Velvety suede upper with gold accents for special occasions.',
        'price' => 3299.00,
        'brand' => 'puma',
        'cat' => 'men-party-weding',
        'colors' => ['Black', 'Navy', 'Maroon'],
    ],
];

$sizes = ['7', '8', '9'];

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
        $sku = 'M' . $productId . $size . strtoupper(substr($color, 0, 1));
        $vstmt = $c->prepare('INSERT INTO product_variants (product_id, size, color, sku, additional_price, stock_quantity, created_at, updated_at) VALUES (?, ?, ?, ?, 0.00, 20, NOW(), NOW()) ON DUPLICATE KEY UPDATE color=VALUES(color), stock_quantity=VALUES(stock_quantity), updated_at=NOW()');
        $vstmt->bind_param('isss', $productId, $size, $color, $sku);
        $vstmt->execute();
        $vstmt->close();
        $colorIndex++;
    }
}

echo "Men products and variants upserted." . PHP_EOL;
