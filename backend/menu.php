<?php
declare(strict_types=1);

require __DIR__ . '/db.php';

header('Content-Type: application/json');

$conn = get_db();
$result = $conn->query('SELECT id, name, category, price, description, image_url, featured_flag FROM products ORDER BY category, name');

$items = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $items[] = [
            'id' => (int) $row['id'],
            'name' => $row['name'],
            'category' => $row['category'],
            'price' => (float) $row['price'],
            'description' => $row['description'],
            'image_url' => $row['image_url'],
            'featured' => (bool) $row['featured_flag'],
        ];
    }
    $result->free();
}

echo json_encode([
    'success' => true,
    'count' => count($items),
    'items' => $items
]);

