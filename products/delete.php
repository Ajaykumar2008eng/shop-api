<?php
require_once __DIR__ . '/../helpers/auth.php';
require_once __DIR__ . '/../helpers/upload.php';
method_only('POST');
require_admin($pdo);

$id = (int)(input()['id'] ?? 0);
$st = $pdo->prepare('SELECT image FROM products WHERE id = ?');
$st->execute([$id]);
$p = $st->fetch();
if (!$p) fail('Product not found', 404);

$pdo->prepare('DELETE FROM products WHERE id = ?')->execute([$id]);
delete_image($p['image']);
json_out(['ok' => true]);
