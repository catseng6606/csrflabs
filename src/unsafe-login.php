<?php
require_once __DIR__ . '/includes/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === TEST_USERNAME && $password === TEST_PASSWORD) {
        $_SESSION['logged_in'] = true;
        $_SESSION['username']  = $username;
        $_SESSION['balance']   = 100000;
        header('Location: unsafe-account.php');
        exit;
    } else {
        $error = '帳號或密碼錯誤';
    }
}
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>不安全登入 - CSRF 教學</title>
    <style>
        body { font-family: sans-serif; max-width: 400px; margin: 40px auto; padding: 0 20px; line-height: 1.7; }
        input, button { display: block; width: 100%; margin: 8px 0 16px; padding: 8px; box-sizing: border-box; }
        button { background: #dc3545; color: #fff; border: none; padding: 10px; font-size: 1em; border-radius: 4px; cursor: pointer; }
        .error { color: #dc3545; }
    </style>
</head>
<body>

<?php
render_description(
    '⚠️ 不安全登入 — 無 CSRF 防護',
    "此頁面沒有任何 CSRF 防護機制。登入後，帳戶頁面會內嵌惡意圖片，\n"
    . "當瀏覽器載入圖片時會自動觸發轉帳請求，且轉帳將成功執行。"
);
?>

<h2>🔓 不安全登入</h2>

<?php if ($error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post">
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
