<?php
require_once __DIR__ . '/../helpers/auth.php';
require_once __DIR__ . '/../helpers/upload.php';
method_only('POST');
require_admin($pdo);

$in = input();
$name = trim($in['name'] ?? '');
$desc = trim($in['description'] ?? '');
$price = $in['price'] ?? '';
$stock = $in['stock'] ?? '';
$cat = (int)($in['category_id'] ?? 0);

if ($name === '') fail('Product name is required');
if (!is_numeric($price) || $price < 0) fail('Enter a valid price');
if (!is_numeric($stock) || $stock < 0 || (int)$stock != $stock) fail('Stock must be a whole number');
if ($cat < 1) fail('Choose a category');

$image = isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE
    ? save_image($_FILES['image']) : null;

$st = $pdo->prepare('INSERT INTO products (category_id, name, description, price, stock, image) VALUES (?, ?, ?, ?, ?, ?)');
$st->execute([$cat, $name, $desc, $price, (int)$stock, $image]);
json_out(['id' => (int)$pdo->lastInsertId()], 201);
