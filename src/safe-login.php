<?php
require_once __DIR__ . '/includes/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token    = $_POST['csrf_token'] ?? '';

    if (!verify_csrf_token($token)) {
        $error = '⚠️ CSRF 攻擊 detected！無效的 Token';
    } else {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        if ($username === TEST_USERNAME && $password === TEST_PASSWORD) {
            $_SESSION['logged_in']       = true;
            $_SESSION['username']        = $username;
            $_SESSION['balance']         = 100000;
            $_SESSION['csrf_protected']  = true;
            header('Location: safe-account.php');
            exit;
        } else {
            $error = '帳號或密碼錯誤';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>安全登入 - CSRF 教學</title>
    <style>
        body { font-family: sans-serif; max-width: 400px; margin: 40px auto; padding: 0 20px; line-height: 1.7; }
        input, button { display: block; width: 100%; margin: 8px 0 16px; padding: 8px; box-sizing: border-box; }
        button { background: #28a745; color: #fff; border: none; padding: 10px; font-size: 1em; border-radius: 4px; cursor: pointer; }
        .error { color: #dc3545; }
    </style>
</head>
<body>

<?php
render_description(
    '🔒 安全登入 — CSRF Token 防護',
    "此頁面使用 CSRF Token 防護機制。每次載入表單時會產生一個隨機 Token 並存入 Session，\n"
    . "表單提交時比對 Token 是否一致。攻擊者無法得知 Token，故偽造請求將被拒絕。"
);
?>

<h2>🔒 安全登入</h2>

<?php if ($error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post">
    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">

    <label for="username">帳號：</label>
    <input type="text" id="username" name="username" value="demo" required>

    <label for="password">密碼：</label>
    <input type="password" id="password" name="password" value="password123" required>

    <button type="submit">登入</button>
</form>

<p><a href="index.php">← 回首頁</a></p>

<?php require __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
