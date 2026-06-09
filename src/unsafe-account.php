<?php
require_once __DIR__ . '/includes/config.php';
redirect_if_not_logged_in('unsafe-login.php');
ensure_balance();

$transfer_msg = '';
$transfer_type = '';

if (isset($_GET['normal']) && $_GET['normal'] === '1') {
    if ($_SESSION['balance'] >= 100) {
        $_SESSION['balance'] -= 100;
        $transfer_msg = '正常扣款 $100 成功！';
        $transfer_type = 'normal';
    } else {
        $transfer_msg = '餘額不足！';
        $transfer_type = 'error';
    }
}

$logout = $_GET['logout'] ?? false;
if ($logout) {
    session_destroy();
    header('Location: unsafe-login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>不安全帳戶 - CSRF 教學</title>
    <style>
        body { font-family: sans-serif; max-width: 600px; margin: 40px auto; padding: 0 20px; line-height: 1.7; }
        .logout { color: #721c24; }
        .balance { font-size: 1.4em; color: #28a745; font-weight: bold; }
        .msg-normal { background: #d4edda; border: 1px solid #c3e6cb; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .transfer-btn { display: inline-block; background: #28a745; color: #fff; padding: 8px 20px; text-decoration: none; border-radius: 4px; margin: 10px 0; }
        .attack-box { border: 2px solid #f5c6cb; background: #f8d7da; padding: 12px; border-radius: 6px; margin: 16px 0; }
        .attack-box img { border: 1px dashed #aaa; padding: 10px; background: #fff; }
    </style>
</head>
<body>

<?php
render_description(
    '⚠️ 不安全帳戶 — 無 CSRF 防護',
    "此頁面沒有任何 CSRF Token 防護機制。\n\n"
    . "1️⃣ <strong>惡意圖片（自動攻擊）</strong>：下方有一張攻擊者植入的惡意圖片，\n"
    . "   瀏覽器載入時自動發送轉帳 GET 請求 → ✅ 轉帳成功（無 Token 檢查）\n\n"
    . "2️⃣ <strong>正常扣款連結（使用者自發）</strong>：由你親自點擊的合法轉帳連結，\n"
    . "   同樣送出 GET 請求 → ✅ 轉帳成功\n\n"
    . "兩者行為完全相同——伺服器無法區分哪個是使用者本意、哪個是攻擊。"
);
?>

<h2>🔓 不安全帳戶</h2>
<p>歡迎，<strong><?= htmlspecialchars($_SESSION['username'] ?? '') ?></strong></p>
<p class="balance">$<?= number_format($_SESSION['balance'] ?? 0) ?></p>
<p style="font-size: 0.85em; color: #888;">每次扣款 $100</p>

<?php if ($transfer_msg): ?>
    <div class="msg-normal"><?= htmlspecialchars($transfer_msg) ?></div>
<?php endif; ?>

<h3>① 攻擊示範（惡意圖片）</h3>
<div class="attack-box">
    <p>下方是一張攻擊者植入的惡意圖片——點開檢查網址，它其實是：</p>
    <p><code>transfer.php?to=attacker</code></p>
    <img src="transfer.php?to=attacker">
    <p style="color: #888; font-size: 0.85em;">
        <em>瀏覽器載入圖片時自動送出 GET 請求，無 Token 檢查 → 轉帳成功，餘額減少</em>
    </p>
</div>

<h3>② 正常扣款（使用者自發）</h3>
<p>點擊下方連結，從你的帳戶正常扣款 $100：</p>
<a class="transfer-btn" href="?normal=1">扣款 $100</a>
<p style="font-size: 0.85em; color: #888;">
    <em>這也是 GET 請求，伺服器收到的請求格式與惡意圖片完全相同。</em>
</p>

<hr>
<p><a class="logout" href="?logout=1">登出</a></p>

<?php require __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
