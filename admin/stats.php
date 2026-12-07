<?php
require_once __DIR__ . '/../helpers/auth.php';
require_admin($pdo);

$count = fn(string $sql) => (int)$pdo->query($sql)->fetchColumn();

json_out([
    'products' => $count('SELECT COUNT(*) FROM products'),
    'orders'   => $count('SELECT COUNT(*) FROM orders'),
    'users'    => $count("SELECT COUNT(*) FROM users WHERE role = 'user'"),
    'revenue'  => (float)$pdo->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status <> 'Cancelled'")->fetchColumn(),
    'latest'   => $pdo->query('SELECT o.id, o.total, o.status, o.name, o.created_at FROM orders o ORDER BY o.id DESC LIMIT 5')->fetchAll(),
]);
