<?php require_once __DIR__ . '/includes/config.php'; ?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <title>CSRF 教學示範</title>
    <style>
        body { font-family: sans-serif; max-width: 700px; margin: 40px auto; padding: 0 20px; line-height: 1.7; }
        h1 { color: #333; }
        .nav { margin: 24px 0; }
        .nav a { display: inline-block; margin-right: 16px; padding: 10px 20px; text-decoration: none; border-radius: 6px; font-weight: bold; }
        .nav a.unsafe { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .nav a.safe   { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    </style>
</head>
<body>

<?php
render_description(
    'CSRF 跨站請求偽造教學',
    "這個專案示範 CSRF 攻擊的原理與防護方式。\n\n"
    . "• 不安全登入：登入後頁面會內嵌惡意圖片，圖片自動觸發轉帳請求（無 CSRF 防護）\n"
    . "• 安全登入：登入後頁面同樣內嵌惡意圖片，但因 CSRF Token 防護，轉帳被拒絕\n\n"
    . "兩種登入使用完全相同的惡意圖片網址，但結果截然不同。"
);
?>

<h1>CSRF 教學示範</h1>

<p>請選擇一種登入方式體驗 CSRF 攻擊與防護：</p>

<div class="nav">
    <a class="unsafe" href="unsafe-login.php">🔓 不安全登入</a>
    <a class="safe" href="safe-login.php">🔒 安全登入</a>
</div>

<h2>什麼是 CSRF？</h2>
<p>CSRF（Cross-Site Request Forgery，跨站請求偽造）是一種攻擊手法，攻擊者透過偽造請求，
讓已登入的使用者在不知情的情況下執行非自願的操作（如轉帳、更改密碼等）。</p>

<p>常見的攻擊載體包括惡意圖片、隱藏表單自動提交、<code>&lt;script&gt;</code> 標籤等。
當使用者瀏覽器載入這些內容時，會自動帶上該網站的 Cookie（包括 Session），
使伺服器誤以為是使用者本人的合法請求。</p>

<h2>如何防護？</h2>
<p>CSRF Token 是最常見的防護方式之一：伺服器在表單中嵌入一個隨機產生的 Token，
並在提交時驗證。由於攻擊者無法得知使用者的 Token，偽造請求將被拒絕。</p>

<?php require __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
