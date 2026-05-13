<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../config/database.php';

try {

    $payload = json_decode(file_get_contents('php://input'), true);

    $orderId = (int)($payload['order_id'] ?? 0);

    if ($orderId <= 0) {
        throw new RuntimeException('Invalid order ID.');
    }

    $db = getDbConnection();

    $db->begin_transaction();

    $deleteItems = $db->prepare(
        "DELETE FROM order_items WHERE order_id = ?"
    );

    $deleteItems->bind_param("i", $orderId);
    $deleteItems->execute();

    $deleteOrder = $db->prepare(
        "DELETE FROM orders WHERE id = ?"
    );

    $deleteOrder->bind_param("i", $orderId);
    $deleteOrder->execute();

    $db->commit();

    echo json_encode([
        'success' => true,
        'message' => 'Order deleted successfully.'
    ]);

} catch (Throwable $e) {

    if (isset($db)) {
        $db->rollback();
    }

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}