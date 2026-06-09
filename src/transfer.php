<?php
require_once __DIR__ . '/includes/config.php';

if (!is_logged_in()) {
    http_response_code(403);
    echo '請先登入';
    exit;
}

ensure_balance();

$to = $_GET['to'] ?? 'unknown';
$transfer_amount = 100;

$csrf_protected = !empty($_SESSION['csrf_protected']);

if ($csrf_protected) {
    $token = $_GET['csrf_token'] ?? '';
    if (!verify_csrf_token($token)) {
        http_response_code(403);
        echo 'CSRF 攻擊 detected！轉帳已拒絕';
        exit;
    }
}

if ($_SESSION['balance'] < $transfer_amount) {
    echo '餘額不足，轉帳失敗';
    exit;
}

$_SESSION['balance'] -= $transfer_amount;

echo '轉帳成功！已轉帳 $' . $transfer_amount
    . ' 給 ' . htmlspecialchars($to)
    . '，目前餘額：$' . $_SESSION['balance'];
