<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    ini_set('session.cookie_secure', !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? '1' : '0');
    session_start();
}
function requireRole(string $role): void {
    global $conn;
    require_once __DIR__ . '/db.php';
    $db = $conn;
    if (empty($_SESSION['user']['id']) || ($_SESSION['user']['role'] ?? '') !== $role) {
        header('Location: index.php'); exit;
    }
    $id = (int)$_SESSION['user']['id'];
    $stmt = $db->prepare('SELECT role FROM employees WHERE id=?');
    $stmt->bind_param('i',$id); $stmt->execute();
    $current = $stmt->get_result()->fetch_assoc();
    if (!$current || $current['role'] !== $role) {
        $_SESSION = []; session_destroy(); header('Location: index.php'); exit;
    }
}
function h($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function csrfField(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . h($_SESSION['csrf']) . '">';
}
function requireCSRF(): void {
    if (!is_string($_POST['csrf'] ?? null) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        http_response_code(403); exit('Invalid request.');
    }
}
