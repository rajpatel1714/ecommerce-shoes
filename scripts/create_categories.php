<?php
$c = new mysqli('127.0.0.1', 'root', '', 'ecommerce_shoes');
if ($c->connect_error) {
    fwrite(STDERR, $c->connect_error . PHP_EOL);
    exit(1);
}

$categories = [
    ['name' => 'Men', 'slug' => 'men'],
    ['name' => 'Women', 'slug' => 'women'],
    ['name' => 'Kids', 'slug' => 'kids'],
    ['name' => 'Sports', 'slug' => 'men-sports', 'parent_slug' => 'men'],
    ['name' => 'Rajasthani', 'slug' => 'men-rajasthani', 'parent_slug' => 'men'],
    ['name' => 'Party/Weding', 'slug' => 'men-party-weding', 'parent_slug' => 'men'],
    ['name' => 'Running', 'slug' => 'women-running', 'parent_slug' => 'women'],
    ['name' => 'Hills', 'slug' => 'women-hills', 'parent_slug' => 'women'],
    ['name' => 'Party/Functions', 'slug' => 'women-party-functions', 'parent_slug' => 'women'],
    ['name' => 'School shoes', 'slug' => 'kids-school-shoes', 'parent_slug' => 'kids'],
    ['name' => 'Light shoes', 'slug' => 'kids-light-shoes', 'parent_slug' => 'kids'],
    ['name' => 'Snickers', 'slug' => 'kids-snickers', 'parent_slug' => 'kids'],
];

foreach ($categories as $cat) {
    $parentId = null;
    if (!empty($cat['parent_slug'])) {
        $ps = $c->prepare('SELECT id FROM categories WHERE slug = ? LIMIT 1');
        $ps->bind_param('s', $cat['parent_slug']);
        $ps->execute();
        $res = $ps->get_result();
        if ($row = $res->fetch_assoc()) {
            $parentId = (int) $row['id'];
        }
        $ps->close();
    }

    if ($parentId === null && !empty($cat['parent_slug'])) {
        continue;
    }

    if ($parentId === null) {
        $stmt = $c->prepare('INSERT INTO categories (name, slug, parent_id, created_at, updated_at) VALUES (?, ?, NULL, NOW(), NOW()) ON DUPLICATE KEY UPDATE name=VALUES(name), updated_at=NOW()');
        $stmt->bind_param('ss', $cat['name'], $cat['slug']);
        $stmt->execute();
        $stmt->close();
    } else {
        $stmt = $c->prepare('INSERT INTO categories (name, slug, parent_id, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW()) ON DUPLICATE KEY UPDATE name=VALUES(name), parent_id=VALUES(parent_id), updated_at=NOW()');
        $stmt->bind_param('ssi', $cat['name'], $cat['slug'], $parentId);
        $stmt->execute();
        $stmt->close();
    }
}

echo "Categories upserted." . PHP_EOL;
