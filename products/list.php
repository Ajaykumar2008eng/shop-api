<?php
require_once __DIR__ . '/../helpers/auth.php';

$where = [];
$params = [];

if (!empty($_GET['category'])) {
    $where[] = 'p.category_id = ?';
    $params[] = (int)$_GET['category'];
}
if (!empty($_GET['search'])) {
    $where[] = '(p.name LIKE ? OR p.description LIKE ?)';
    $like = '%' . trim($_GET['search']) . '%';
    $params[] = $like;
    $params[] = $like;
}

// ORDER BY cannot be a bound parameter, so it comes from a fixed whitelist
$orderMap = ['price_asc' => 'p.price ASC', 'price_desc' => 'p.price DESC', 'newest' => 'p.id DESC'];
$order = $orderMap[$_GET['sort'] ?? 'newest'] ?? 'p.id DESC';
$limit = isset($_GET['limit']) ? max(1, min(100, (int)$_GET['limit'])) : 100;

$sql = 'SELECT p.*, c.name AS category_name FROM products p
        LEFT JOIN categories c ON c.id = p.category_id'
     . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
     . " ORDER BY $order LIMIT ?";

$st = $pdo->prepare($sql);
foreach ($params as $i => $v) $st->bindValue($i + 1, $v);
$st->bindValue(count($params) + 1, $limit, PDO::PARAM_INT);
$st->execute();
json_out($st->fetchAll());
