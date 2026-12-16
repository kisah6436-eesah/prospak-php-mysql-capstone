<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params(['httponly'=>true,'secure'=>$secure,'samesite'=>'Lax']);
    session_start();
}
function e(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function verify_csrf(): void {
    $token = $_POST['_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419); exit('Invalid or expired form token. Return to the form and try again.');
    }
}
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void { if (!current_user()) { header('Location: ?page=login'); exit; } }
function flash(string $message): void { $_SESSION['flash'] = $message; }
function take_flash(): ?string { $value = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $value; }
function redirect(string $url): never { header('Location: '.$url); exit; }
function valid_title(string $title): bool { return mb_strlen(trim($title)) >= 3 && mb_strlen(trim($title)) <= 150; }
