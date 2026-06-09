# CSRF Labs — CSRF 跨站請求偽造教學

本專案是一個 PHP 示範應用，透過不安全與安全兩種登入實作，讓學習者親身體驗 **CSRF（Cross-Site Request Forgery）** 攻擊的原理與防護機制。

## 功能

- **首頁**：CSRF 攻擊原理說明 + 兩種登入入口
- **不安全登入**：無 CSRF 防護，登入後內嵌惡意圖片觸發轉帳
- **安全登入**：使用 CSRF Token 防護，惡意圖片請求被拒絕
- **轉帳模擬**：依 Session 狀態決定是否要求 CSRF Token

兩種登入使用**完全相同的惡意圖片網址**，但因 Session 中的 `csrf_protected` 旗標不同，轉帳結果截然不同。

## 快速開始

```bash
# 啟動 Docker 環境
docker compose up -d

# 開啟瀏覽器
open http://localhost:8080
```

### 測試帳號

| 帳號 | 密碼 |
|------|------|
| demo | password123 |

## 教學流程

1. 瀏覽首頁閱讀 CSRF 說明
2. 點選「不安全登入」→ 登入後看到惡意圖片成功轉帳
3. 回首頁 → 點選「安全登入」→ 登入後看到同一張圖片但轉帳被拒絕
4. 比較兩種登入方式的行為差異

### 說明區塊

每個頁面頂部的「📘」說明區塊解釋了該頁面的 CSRF 概念，幫助學習者理解每一步的意義。

## 技術架構

- **語言**：PHP 8.2（無框架）
- **認證**：Session-based
- **伺服器**：Apache（mod_rewrite）
- **環境**：Docker（`php:8.2-apache`）
- **無資料庫**：所有狀態存於 Session

### 防護機制

安全登入使用 `bin2hex(random_bytes(32))` 產生 CSRF Token，儲存於 Session。轉帳端點透過 `$_SESSION['csrf_protected']` 旗標判斷是否需驗證 Token。

## 免責聲明

> ⚠️ **本專案僅供 CSRF 教學用途**。包含的漏洞程式碼（不安全登入）僅為示範，請勿用於任何非法或未經授權的活動。使用本專案所產生的任何後果由使用者自行承擔。
