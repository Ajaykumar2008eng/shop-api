<?php
// Include this at the top of every endpoint. It loads CORS + the PDO connection.
require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/db.php';

set_exception_handler(function ($e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error. Please try again.']);
    exit;
});

function json_out($data, int $code = 200): void {
    http_response_code($code);
    echo json_encode($data);
    exit;
}

function fail(string $msg, int $code = 400): void {
    json_out(['error' => $msg], $code);
}

function method_only(string $method): void {
    if ($_SERVER['REQUEST_METHOD'] !== $method) fail('Method not allowed', 405);
}

// JSON body, or form fields when the request is multipart
function input(): array {
    $d = json_decode(file_get_contents('php://input'), true);
    return is_array($d) ? $d : $_POST;
}

function bearer_token(): string {
    $h = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if (!$h && function_exists('getallheaders')) {
        foreach (getallheaders() as $k => $v) {
            if (strtolower($k) === 'authorization') $h = $v;
        }
    }
    return preg_match('/^Bearer\s+(\S+)$/i', $h, $m) ? $m[1] : '';
}

function require_user(PDO $pdo): array {
    $token = bearer_token();
    if ($token === '') fail('Please log in first', 401);
    $st = $pdo->prepare('SELECT id, name, email, role FROM users WHERE token = ?');
    $st->execute([$token]);
    $u = $st->fetch();
    if (!$u) fail('Your session has expired. Please log in again', 401);
    return $u;
}

function require_admin(PDO $pdo): array {
    $u = require_user($pdo);
    if ($u['role'] !== 'admin') fail('Admins only', 403);
    return $u;
}
