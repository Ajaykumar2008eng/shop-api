<?php
require_once __DIR__ . '/../helpers/auth.php';
method_only('POST');
require_admin($pdo);

$in = input();
$id = (int)($in['id'] ?? 0);
$status = $in['status'] ?? '';
if (!in_array($status, ['Pending', 'Shipped', 'Delivered', 'Cancelled'], true)) fail('Invalid status');

$st = $pdo->prepare('SELECT status FROM orders WHERE id = ?');
$st->execute([$id]);
$o = $st->fetch();
if (!$o) fail('Order not found', 404);

$pdo->beginTransaction();
$pdo->prepare('UPDATE orders SET status = ? WHERE id = ?')->execute([$status, $id]);
// Cancelling puts the items back in stock
if ($status === 'Cancelled' && $o['status'] !== 'Cancelled') {
    $pdo->prepare('UPDATE products p JOIN order_items oi ON oi.product_id = p.id
                   SET p.stock = p.stock + oi.qty WHERE oi.order_id = ?')->execute([$id]);
}
$pdo->commit();
json_out(['ok' => true, 'status' => $status]);
