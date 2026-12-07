<?php
require_once __DIR__ . '/../helpers/auth.php';

$st = $pdo->prepare('SELECT p.*, c.name AS category_name FROM products p
                     LEFT JOIN categories c ON c.id = p.category_id WHERE p.id = ?');
$st->execute([(int)($_GET['id'] ?? 0)]);
$p = $st->fetch();
if (!$p) fail('Product not found', 404);
json_out($p);
