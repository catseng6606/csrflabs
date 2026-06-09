<?php
require_once __DIR__ . '/includes/config.php';
redirect_if_not_logged_in('safe-login.php');
ensure_balance();

$transfer_msg = '';
$transfer_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['normal'])) {
    $token = $_POST['csrf_token'] ?? '';
    if (verify_csrf_token($token) && $_SESSION['balance'] >= 100) {
        $_SESSION['balance'] -= 100;
        $transfer_msg = '正常扣款 $100 成功！（CSRF Token 驗證通過）';
        $transfer_type = 'normal';
    } elseif (!verify_csrf_token($token)) {
        $transfer_msg = 'CSRF Token 驗證失敗！';
        $transfer_type = 'error';
    } else {
        $transfer_msg = '餘額不足！';
        $transfer_type = 'error';
    }
}

$logout = $_GET['logout'] ?? false;
if ($logout) {
    session_destroy();
    header('Location: safe-login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>安全帳戶 - CSRF 教學</title>
    <style>
        body { font-family: sans-serif; max-width: 600px; margin: 40px auto; padding: 0 20px; line-height: 1.7; }
        .logout { color: #155724; }
        .balance { font-size: 1.4em; color: #28a745; font-weight: bold; }
        .msg-normal { background: #d4edda; border: 1px solid #c3e6cb; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .msg-error { background: #f8d7da; border: 1px solid #f5c6cb; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .transfer-btn { background: #28a745; color: #fff; padding: 8px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 1em; margin: 10px 0; }
        .attack-box { border: 2px solid #f5c6cb; background: #f8d7da; padding: 12px; border-radius: 6px; margin: 16px 0; }
        .attack-box img { border: 1px dashed #aaa; padding: 10px; background: #fff; }
        .token-demo { font-family: monospace; background: #eee; padding: 2px 6px; border-radius: 3px; font-size: 0.85em; word-break: break-all; }
    </style>
</head>
<body>

<?php
render_description(
    '🔒 安全帳戶 — CSRF Token 防護',
    "此頁面使用 CSRF Token 防護機制。\n\n"
    . "1️⃣ <strong>惡意圖片（自動攻擊）</strong>：瀏覽器載入時自動送出 GET 請求，\n"
    . "   因請求中無 CSRF Token → ❌ 轉帳被拒絕\n\n"
    . "2️⃣ <strong>正常扣款表單（使用者自發）</strong>：表單內含隱藏的 CSRF Token，\n"
    . "   伺服器比對 Token 一致後才執行扣款 → ✅ 扣款成功\n\n"
    . "攻擊者無法知道你的 CSRF Token，所以偽造的圖片請求永遠失敗。"
);
?>

<h2>🔒 安全帳戶</h2>
<p>歡迎，<strong><?= htmlspecialchars($_SESSION['username'] ?? '') ?></strong></p>
<p class="balance">$<?= number_format($_SESSION['balance'] ?? 0) ?></p>
<p style="font-size: 0.85em; color: #888;">每次扣款 $100</p>

<?php if ($transfer_msg): ?>
    <div class="<?= $transfer_type === 'normal' ? 'msg-normal' : 'msg-error' ?>">
        <?= htmlspecialchars($transfer_msg) ?>
    </div>
<?php endif; ?>

<h3>① 攻擊示範（惡意圖片 — 被阻擋）</h3>
<div class="attack-box">
    <p>下方是同一張惡意圖片，但這次轉帳被拒絕：</p>
    <p><code>transfer.php?to=attacker</code></p>
    <img src="transfer.php?to=attacker">
    <p style="color: #888; font-size: 0.85em;">
        <em>瀏覽器自動發送的 GET 請求沒有 CSRF Token → 轉帳被拒絕（餘額不變）</em>
    </p>
</div>

<h3>② 正常扣款（使用者自發）</h3>
<p>點擊下方按鈕，透過 CSRF Token 驗證正常扣款 $100：</p>
<form method="post" style="margin: 0;">
    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
    <input type="hidden" name="normal" value="1">
    <button type="submit" class="transfer-btn">扣款 $100（含 Token）</button>
</form>
<p style="font-size: 0.85em; color: #888;">
    <em>此表單包含隱藏的 CSRF Token：</em>
    <span class="token-demo"><?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?></span>
</p>

<hr>
<p><a class="logout" href="?logout=1">登出</a></p>

<?php require __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
