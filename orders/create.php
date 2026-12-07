<?php
require_once __DIR__ . '/../helpers/auth.php';
method_only('POST');
$user = require_user($pdo);

$in = input();
$name = trim($in['name'] ?? '');
$phone = trim($in['phone'] ?? '');
$address = trim($in['address'] ?? '');
$items = $in['items'] ?? [];

if (strlen($name) < 2) fail('Please enter your name');
if (!preg_match('/^[0-9+\-\s]{7,15}$/', $phone)) fail('Please enter a valid phone number');
if (strlen($address) < 5) fail('Please enter your delivery address');
if (!is_array($items) || !$items) fail('Your cart is empty');

// Merge duplicate products so the stock check is correct
$wanted = [];
foreach ($items as $it) {
    $id = (int)($it['id'] ?? 0);
    $qty = (int)($it['qty'] ?? 0);
    if ($id < 1 || $qty < 1) fail('Invalid cart item');
    $wanted[$id] = ($wanted[$id] ?? 0) + $qty;
}

try {
    $pdo->beginTransaction();
    $sel = $pdo->prepare('SELECT id, name, price, stock FROM products WHERE id = ? FOR UPDATE');
    $total = 0;
    $lines = [];

    foreach ($wanted as $id => $qty) {
        $sel->execute([$id]);
        $p = $sel->fetch();
        if (!$p) throw new RuntimeException('A product in your cart is no longer available');
        if ($p['stock'] < $qty) throw new RuntimeException("Only {$p['stock']} left of {$p['name']}");
        $total += $p['price'] * $qty;          // price always comes from the database
        $lines[] = [$id, $qty, $p['price']];
    }

    $pdo->prepare("INSERT INTO orders (user_id, total, status, name, phone, address) VALUES (?, ?, 'Pending', ?, ?, ?)")
        ->execute([$user['id'], $total, $name, $phone, $address]);
    $orderId = (int)$pdo->lastInsertId();

    $ins = $pdo->prepare('INSERT INTO order_items (order_id, product_id, qty, price) VALUES (?, ?, ?, ?)');
    $dec = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');
    foreach ($lines as [$pid, $qty, $price]) {
        $ins->execute([$orderId, $pid, $qty, $price]);
        $dec->execute([$qty, $pid]);
    }

    $pdo->commit();
    json_out(['order_id' => $orderId], 201);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    if ($e instanceof RuntimeException) fail($e->getMessage());
    throw $e;
}
