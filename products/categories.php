<?php
require_once __DIR__ . '/../helpers/auth.php';
json_out($pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll());
