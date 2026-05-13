<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../config/database.php';

try {
    $payload = json_decode(file_get_contents('php://input'), true);

    $orderId = (int)($payload['order_id'] ?? 0);
    $status = trim($payload['status'] ?? '');

    if ($orderId <= 0 || $status === '') {
        throw new RuntimeException('Invalid data.');
    }

    $db = getDbConnection();

    $stmt = $db->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $orderId);
    $stmt->execute();

    echo json_encode([
        'success' => true,
        'message' => 'Status updated.'
    ]);

} catch (Throwable $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}