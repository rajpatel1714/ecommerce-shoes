<?php
$c = new mysqli('127.0.0.1', 'root', '', 'ecommerce_shoes');
if ($c->connect_error) {
    fwrite(STDERR, $c->connect_error . PHP_EOL);
    exit(1);
}
$c->set_charset('utf8mb4');

// For each product, ensure all size/color combinations exist
$products = $c->query("SELECT DISTINCT product_id FROM product_variants");
if (!$products) {
    fwrite(STDERR, "No variants found.\n");
    exit(1);
}

while ($p = $products->fetch_assoc()) {
    $productId = (int)$p['product_id'];

    $sizesRes = $c->query("SELECT DISTINCT size FROM product_variants WHERE product_id = {$productId}");
    $colorsRes = $c->query("SELECT DISTINCT color FROM product_variants WHERE product_id = {$productId}");
    if (!$sizesRes || !$colorsRes) {
        continue;
    }

    $sizes = [];
    while ($row = $sizesRes->fetch_assoc()) {
        $sizes[] = $row['size'];
    }

    $colors = [];
    while ($row = $colorsRes->fetch_assoc()) {
        $colors[] = $row['color'];
    }

    foreach ($sizes as $size) {
        foreach ($colors as $color) {
            $check = $c->prepare('SELECT id FROM product_variants WHERE product_id = ? AND size = ? AND color = ? LIMIT 1');
            $check->bind_param('iss', $productId, $size, $color);
            $check->execute();
            $res = $check->get_result();
            $exists = $res && $res->fetch_assoc();
            $check->close();

            if ($exists) {
                continue;
            }

            $baseSku = 'P' . $productId . $size . strtoupper(substr($color, 0, 1));
            $sku = $baseSku;
            $i = 1;
            while (true) {
                $skuCheck = $c->prepare('SELECT id FROM product_variants WHERE sku = ? LIMIT 1');
                $skuCheck->bind_param('s', $sku);
                $skuCheck->execute();
                $skuRes = $skuCheck->get_result();
                $skuExists = $skuRes && $skuRes->fetch_assoc();
                $skuCheck->close();
                if (!$skuExists) {
                    break;
                }
                $i++;
                $sku = $baseSku . $i;
            }

            $stmt = $c->prepare('INSERT INTO product_variants (product_id, size, color, sku, additional_price, stock_quantity, created_at, updated_at) VALUES (?, ?, ?, ?, 0.00, 20, NOW(), NOW())');
            $stmt->bind_param('isss', $productId, $size, $color, $sku);
            $stmt->execute();
            $stmt->close();
        }
    }
}

echo "Variants backfilled." . PHP_EOL;
