<?php
require_once __DIR__ . '/../helpers/auth.php';
method_only('POST');

$in = input();
$name = trim($in['name'] ?? '');
$email = strtolower(trim($in['email'] ?? ''));
$password = $in['password'] ?? '';

if (strlen($name) < 2) fail('Please enter your name');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) fail('Please enter a valid email');
if (strlen($password) < 6) fail('Password must be at least 6 characters');

$st = $pdo->prepare('SELECT id FROM users WHERE email = ?');
$st->execute([$email]);
if ($st->fetch()) fail('An account with this email already exists', 409);

$token = bin2hex(random_bytes(32));
$st = $pdo->prepare("INSERT INTO users (name, email, password, role, token) VALUES (?, ?, ?, 'user', ?)");
$st->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $token]);

json_out([
    'token' => $token,
    'user'  => ['id' => (int)$pdo->lastInsertId(), 'name' => $name, 'email' => $email, 'role' => 'user'],
], 201);
