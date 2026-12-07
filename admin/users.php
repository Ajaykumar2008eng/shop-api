<?php
require_once __DIR__ . '/../helpers/auth.php';
require_admin($pdo);

json_out($pdo->query("SELECT u.id, u.name, u.email, u.created_at, COUNT(o.id) AS orders
                      FROM users u LEFT JOIN orders o ON o.user_id = u.id
                      WHERE u.role = 'user' GROUP BY u.id ORDER BY u.id DESC")->fetchAll());
