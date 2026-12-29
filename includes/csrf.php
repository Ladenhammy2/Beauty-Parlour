<?php
function csrf_token() {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field() {
    echo '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function csrf_verify() {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    $known = $_SESSION['csrf_token'] ?? '';
    $sent = $_POST['csrf_token'] ?? '';
    if ($known === '' || $sent === '' || !hash_equals($known, $sent)) {
        http_response_code(403);
        die('Invalid CSRF token.');
    }
}
