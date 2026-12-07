<?php
require_once __DIR__ . '/../helpers/auth.php';
method_only('POST');

$in = input();
$email = strtolower(trim($in['email'] ?? ''));
$password = $in['password'] ?? '';
if ($email === '' || $password === '') fail('Enter your email and password');

$st = $pdo->prepare('SELECT * FROM users WHERE email = ?');
$st->execute([$email]);
$u = $st->fetch();
if (!$u || !password_verify($password, $u['password'])) fail('Wrong email or password', 401);

$token = bin2hex(random_bytes(32));
$pdo->prepare('UPDATE users SET token = ? WHERE id = ?')->execute([$token, $u['id']]);

json_out([
    'token' => $token,
    'user'  => ['id' => (int)$u['id'], 'name' => $u['name'], 'email' => $u['email'], 'role' => $u['role']],
]);
