<?php
require_once __DIR__ . '/../helpers/auth.php';
require_admin($pdo);

$valid = ['Pending', 'Shipped', 'Delivered', 'Cancelled'];
$status = $_GET['status'] ?? '';

$sql = 'SELECT o.id, o.total, o.status, o.name, o.phone, o.created_at, u.email
        FROM orders o JOIN users u ON u.id = o.user_id';
$params = [];
if (in_array($status, $valid, true)) {
    $sql .= ' WHERE o.status = ?';
    $params[] = $status;
}
$st = $pdo->prepare($sql . ' ORDER BY o.id DESC');
$st->execute($params);
json_out($st->fetchAll());
