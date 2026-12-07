<?php
require_once __DIR__ . '/../helpers/auth.php';
require_once __DIR__ . '/../helpers/upload.php';
method_only('POST');
require_admin($pdo);

$in = input();
$id = (int)($in['id'] ?? 0);
$name = trim($in['name'] ?? '');
$desc = trim($in['description'] ?? '');
$price = $in['price'] ?? '';
$stock = $in['stock'] ?? '';
$cat = (int)($in['category_id'] ?? 0);

$st = $pdo->prepare('SELECT image FROM products WHERE id = ?');
$st->execute([$id]);
$old = $st->fetch();
if (!$old) fail('Product not found', 404);

if ($name === '') fail('Product name is required');
if (!is_numeric($price) || $price < 0) fail('Enter a valid price');
if (!is_numeric($stock) || $stock < 0 || (int)$stock != $stock) fail('Stock must be a whole number');
if ($cat < 1) fail('Choose a category');

$image = $old['image'];
if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
    $image = save_image($_FILES['image']);
    delete_image($old['image']);
}

$st = $pdo->prepare('UPDATE products SET category_id = ?, name = ?, description = ?, price = ?, stock = ?, image = ? WHERE id = ?');
$st->execute([$cat, $name, $desc, $price, (int)$stock, $image, $id]);
json_out(['ok' => true]);
