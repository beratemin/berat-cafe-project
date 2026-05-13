<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../config/database.php';

try {
    $db = getDbConnection();
    $category = $_GET['category'] ?? '';

    $sql = 'SELECT id, name, description, category, price, image_url FROM products WHERE is_active = 1';
    $params = [];

    if ($category === 'coffee' || $category === 'fastfood') {
        $sql .= ' AND category = :category';
        $params['category'] = $category;
    }

    $sql .= ' ORDER BY id ASC';

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $result = $stmt->get_result();
    $products = $result->fetch_all(MYSQLI_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $products,
    ], JSON_THROW_ON_ERROR);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to fetch products.',
        'error' => $e->getMessage(),
    ]);
}
