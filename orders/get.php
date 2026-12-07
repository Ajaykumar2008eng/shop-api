<?php
require_once __DIR__ . '/../helpers/auth.php';
$user = require_user($pdo);

$st = $pdo->prepare('SELECT o.*, u.email FROM orders o JOIN users u ON u.id = o.user_id WHERE o.id = ?');
$st->execute([(int)($_GET['id'] ?? 0)]);
$o = $st->fetch();
// Customers can only open their own orders; admins can open any
if (!$o || ($user['role'] !== 'admin' && (int)$o['user_id'] !== (int)$user['id'])) fail('Order not found', 404);

$it = $pdo->prepare('SELECT oi.product_id, oi.qty, oi.price, COALESCE(p.name, \'Removed product\') AS name, p.image
                     FROM order_items oi LEFT JOIN products p ON p.id = oi.product_id WHERE oi.order_id = ?');
$it->execute([$o['id']]);
$o['items'] = $it->fetchAll();
json_out($o);
