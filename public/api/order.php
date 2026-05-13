<?php
declare(strict_types=1);

ini_set('display_errors', '0');
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../config/database.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
        exit;
    }

    $payload = json_decode(file_get_contents('php://input'), true);

    if (!$payload) {
        throw new RuntimeException('Invalid JSON data.');
    }

    $customerName = trim($payload['customer_name'] ?? '');
    $customerPhone = trim($payload['customer_phone'] ?? '');
    $customerAddress = trim($payload['customer_address'] ?? '');
    $items = $payload['items'] ?? [];

    if ($customerName === '' || $customerPhone === '' || $customerAddress === '') {
        throw new RuntimeException('Customer information is required.');
    }

    if (!is_array($items) || count($items) === 0) {
        throw new RuntimeException('Cart is empty.');
    }

    $db = getDbConnection();
    $db->begin_transaction();

    $total = 0;
    $orderItems = [];

    foreach ($items as $item) {
        $productId = (int)($item['product_id'] ?? 0);
        $quantity = (int)($item['quantity'] ?? 0);

        if ($productId <= 0 || $quantity <= 0) {
            throw new RuntimeException('Invalid cart item.');
        }

        $priceStmt = $db->prepare("SELECT price FROM products WHERE id = ?");
        $priceStmt->bind_param("i", $productId);
        $priceStmt->execute();

        $product = $priceStmt->get_result()->fetch_assoc();

        if (!$product) {
            throw new RuntimeException('Product not found.');
        }

        $unitPrice = (float)$product['price'];
        $total += $unitPrice * $quantity;

        $orderItems[] = [
            'product_id' => $productId,
            'quantity' => $quantity,
            'unit_price' => $unitPrice
        ];
    }

    $stmt = $db->prepare(
        "INSERT INTO orders (customer_name, customer_phone, customer_address, total_amount)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param("sssd", $customerName, $customerPhone, $customerAddress, $total);
    $stmt->execute();

    $orderId = $db->insert_id;

    $itemStmt = $db->prepare(
        "INSERT INTO order_items (order_id, product_id, quantity, unit_price)
         VALUES (?, ?, ?, ?)"
    );

    foreach ($orderItems as $orderItem) {
        $itemStmt->bind_param(
            "iiid",
            $orderId,
            $orderItem['product_id'],
            $orderItem['quantity'],
            $orderItem['unit_price']
        );

        $itemStmt->execute();
    }

    $db->commit();

    echo json_encode([
        'success' => true,
        'message' => 'Order placed successfully.',
        'order_id' => $orderId
    ]);

} catch (Throwable $e) {
    if (isset($db) && $db instanceof mysqli) {
        $db->rollback();
    }

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Order failed.',
        'error' => $e->getMessage()
    ]);
}