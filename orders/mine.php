<?php
require_once __DIR__ . '/../helpers/auth.php';
$user = require_user($pdo);

$st = $pdo->prepare('SELECT id, total, status, name, phone, address, created_at FROM orders WHERE user_id = ? ORDER BY id DESC');
$st->execute([$user['id']]);
$orders = $st->fetchAll();

$itemSt = $pdo->prepare('SELECT oi.product_id, oi.qty, oi.price, COALESCE(p.name, \'Removed product\') AS name, p.image
                         FROM order_items oi LEFT JOIN products p ON p.id = oi.product_id WHERE oi.order_id = ?');
foreach ($orders as &$o) {
    $itemSt->execute([$o['id']]);
    $o['items'] = $itemSt->fetchAll();
}
json_out($orders);
