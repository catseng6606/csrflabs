<?php
session_start();

define('TEST_USERNAME', 'demo');
define('TEST_PASSWORD', 'password123');

function generate_csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token(?string $token): bool
{
    return !empty($token) && hash_equals($_SESSION['csrf_token'] ?? '', $token);
}

function is_logged_in(): bool
{
    return !empty($_SESSION['logged_in']);
}

function redirect_if_not_logged_in(string $login_page): void
{
    if (!is_logged_in()) {
        header('Location: ' . $login_page);
        exit;
    }
}

function ensure_balance(): void
{
    if (is_logged_in() && !isset($_SESSION['balance'])) {
        $_SESSION['balance'] = 100000;
    }
}

function render_description(string $title, string $message): void
{
    echo '<div style="border: 2px solid #ffc107; background: #fffbe6; padding: 12px 16px; margin-bottom: 20px; border-radius: 6px;">';
    echo '<strong>📘 ' . htmlspecialchars($title) . '</strong><br>';
    echo nl2br(htmlspecialchars($message));
    echo '</div>';
}
