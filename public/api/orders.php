<?php
declare(strict_types=1);

ini_set('display_errors', '0');
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../config/database.php';

try {
    $db = getDbConnection();

    $result = $db->query(
        "SELECT id, customer_name, customer_phone, customer_address, total_amount, status, created_at
         FROM orders
         ORDER BY created_at DESC"
    );

    $orders = $result->fetch_all(MYSQLI_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $orders
    ]);

} catch (Throwable $e) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Orders could not be loaded.',
        'error' => $e->getMessage()
    ]);
}