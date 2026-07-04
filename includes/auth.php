<?php
/**
 * Auth & session helpers.
 * Include this at the top of every page that needs session logic.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Strict',
    ]);
}

/** Redirect if user is not logged in */
function require_user(): void {
    if (empty($_SESSION['user_id'])) {
        header('Location: /login.php');
        exit;
    }
}

/** Redirect if admin is not logged in */
function require_admin(): void {
    if (empty($_SESSION['admin_id'])) {
        header('Location: /admin/adminlogin.php');
        exit;
    }
}

/** Store a one-time flash message */
function flash(string $type, string $msg): void {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

/** Render and clear the flash message (call inside HTML body) */
function show_flash(): void {
    if (!isset($_SESSION['flash'])) return;
    $f    = $_SESSION['flash'];
    $type = htmlspecialchars($f['type']);   // 'success' | 'danger' | 'warning'
    $msg  = htmlspecialchars($f['msg']);
    unset($_SESSION['flash']);
    echo <<<HTML
    <div class="alert alert-{$type} alert-dismissible fade show mx-3 mt-3" role="alert">
        {$msg}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    HTML;
}

/** Simple CSRF token (generate once per session) */
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Validate CSRF token from POST; die on mismatch */
function verify_csrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        die('Invalid CSRF token.');
    }
}

/** Sanitize output */
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
