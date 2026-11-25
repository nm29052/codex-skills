# Deployment Guide

Tài liệu tham khảo cho triển khai website. Tạo các file này cùng với project.

---

## 1. .htaccess (Apache / Laragon)

```apache
# ===== SECURITY =====
# Prevent directory listing
Options -Indexes

# Prevent access to sensitive files
<FilesMatch "\.(env|ini|log|sh|sql|bak)$">
    Order Allow,Deny
    Deny from all
</FilesMatch>

# Block access to includes directory (direct access)
<IfModule mod_rewrite.c>
    RewriteEngine On

    # Block direct access to includes/
    RewriteRule ^includes/ - [F,L]

    # Custom error pages
    ErrorDocument 404 /404.php
    ErrorDocument 500 /500.php

    # Remove .php extension (optional, clean URLs)
    # RewriteCond %{REQUEST_FILENAME} !-d
    # RewriteCond %{REQUEST_FILENAME}\.php -f
    # RewriteRule ^(.*)$ $1.php [L]
</IfModule>

# ===== SECURITY HEADERS =====
<IfModule mod_headers.c>
    # Prevent MIME type sniffing
    Header always set X-Content-Type-Options "nosniff"

    # XSS Protection
    Header always set X-XSS-Protection "1; mode=block"

    # Clickjacking protection
    Header always set X-Frame-Options "SAMEORIGIN"

    # Referrer Policy
    Header always set Referrer-Policy "strict-origin-when-cross-origin"

    # Content Security Policy (adjust as needed)
    # Header always set Content-Security-Policy "default-src 'self'; script-src 'self' 'unsafe-inline' https://cdn.tailwindcss.com; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' https://picsum.photos https://images.unsplash.com data:;"
</IfModule>

# ===== PERFORMANCE =====
# Browser caching
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresDefault "access plus 1 month"
    ExpiresByType text/html "access plus 0 seconds"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
    ExpiresByType image/jpeg "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType image/webp "access plus 1 year"
    ExpiresByType image/svg+xml "access plus 1 year"
    ExpiresByType image/x-icon "access plus 1 year"
    ExpiresByType application/x-font-woff2 "access plus 1 year"
</IfModule>

# GZIP Compression
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/css text/xml
    AddOutputFilterByType DEFLATE application/javascript application/json application/xml
    AddOutputFilterByType DEFLATE image/svg+xml
</IfModule>

# ===== CHARSET =====
AddDefaultCharset UTF-8
```

---

## 2. Error Pages

### 404.php — Page Not Found

```php
<?php include 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="vi" class="<?= isset($_COOKIE['theme']) && $_COOKIE['theme'] === 'dark' ? 'dark' : '' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>404 - Không tìm thấy trang | <?= SITE_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/custom.css">
</head>
<body class="font-sans antialiased bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">

<div class="min-h-screen flex items-center justify-center px-4">
    <div class="text-center max-w-lg">
        <!-- 404 Illustration -->
        <div class="text-9xl font-bold gradient-text mb-4">404</div>

        <h1 class="text-3xl font-bold mb-4">Oops! Trang không tồn tại</h1>

        <p class="text-gray-500 dark:text-gray-400 mb-8 text-lg">
            Trang bạn đang tìm kiếm có thể đã bị xóa, đổi tên, hoặc tạm thời không khả dụng.
        </p>

        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="/" class="btn-primary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Về trang chủ
            </a>
            <button onclick="history.back()" class="btn-secondary">
                ← Quay lại trang trước
            </button>
        </div>

        <!-- Quick links -->
        <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Hoặc thử các trang sau:</p>
            <div class="flex flex-wrap gap-3 justify-center">
                <?php
                $quick_links = [
                    ['Trang chủ', '/'],
                    ['Sản phẩm', '/products.php'],
                    ['Giới thiệu', '/about.php'],
                    ['Liên hệ', '/contact.php'],
                ];
                foreach ($quick_links as $link): ?>
                    <a href="<?= $link[1] ?>" class="text-sm px-4 py-2 rounded-full bg-gray-100 dark:bg-gray-800 hover:bg-primary hover:text-white transition-colors">
                        <?= $link[0] ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>
```

### 500.php — Server Error

```php
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>500 - Lỗi máy chủ</title>
    <style>
        /* Inline styles (no external deps — server might be down) */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8fafc;
            color: #1e293b;
            padding: 1rem;
        }
        .container { text-align: center; max-width: 500px; }
        .code { font-size: 6rem; font-weight: 800; color: #ef4444; line-height: 1; }
        h1 { font-size: 1.5rem; margin: 1rem 0; }
        p { color: #64748b; margin-bottom: 2rem; line-height: 1.6; }
        a {
            display: inline-block; padding: 0.75rem 1.5rem;
            background: #3b82f6; color: white; text-decoration: none;
            border-radius: 9999px; font-weight: 600;
            transition: background 0.2s;
        }
        a:hover { background: #2563eb; }
    </style>
</head>
<body>
    <div class="container">
        <div class="code">500</div>
        <h1>Lỗi máy chủ nội bộ</h1>
        <p>Xin lỗi, đã có lỗi xảy ra. Chúng tôi đang khắc phục. Vui lòng thử lại sau ít phút.</p>
        <a href="/">Về trang chủ</a>
    </div>
</body>
</html>
```

---

## 3. Environment Config

Thêm vào đầu `includes/config.php`:

```php
<?php
// ===== ENVIRONMENT =====
define('ENVIRONMENT', 'development'); // 'development' | 'staging' | 'production'

// Error handling based on environment
if (ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', __DIR__ . '/../logs/error.log');
}

// ===== SITE CONFIG =====
define('SITE_NAME', 'ShopViet');
define('SITE_TAGLINE', 'Mua sắm thông minh - Giá tốt mỗi ngày');
define('SITE_URL', ENVIRONMENT === 'production'
    ? 'https://example.com'
    : 'http://localhost/' . basename(dirname(__DIR__))
);
define('SITE_EMAIL', 'contact@example.com');
define('SITE_PHONE', '0912 345 678');

// ===== PATHS =====
define('BASE_PATH', dirname(__DIR__) . '/');
define('INCLUDES_PATH', __DIR__ . '/');
define('ASSETS_URL', SITE_URL . '/assets/');
```

---

## 4. Security Basics

### Input Sanitization

```php
<?php
/**
 * Sanitize user input
 */
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Validate email
 */
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Validate Vietnamese phone number
 */
function validate_phone($phone) {
    $phone = preg_replace('/[\s\-\.]/', '', $phone);
    return preg_match('/^(0|\+84)(3|5|7|8|9)[0-9]{8}$/', $phone);
}
?>
```

### CSRF Protection

```php
<?php
// Generate CSRF token
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Render hidden CSRF field
function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . generate_csrf_token() . '">';
}

// Verify CSRF token
function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>
```

### Usage in Forms

```php
<form method="POST" action="process.php">
    <?= csrf_field() ?>
    <!-- form fields -->
</form>

<?php
// In process.php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        die('Invalid CSRF token');
    }

    $name = sanitize_input($_POST['name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');

    // Validate
    if (!validate_email($email)) {
        $errors[] = 'Email không hợp lệ';
    }
    if ($phone && !validate_phone($phone)) {
        $errors[] = 'Số điện thoại không hợp lệ';
    }
}
?>
```

---

## 5. Deployment Checklist

### Trước khi deploy production
- [ ] Đổi ENVIRONMENT thành 'production'
- [ ] Tắt display_errors
- [ ] Kiểm tra .htaccess hoạt động
- [ ] Test 404 page (truy cập URL không tồn tại)
- [ ] Test 500 page
- [ ] Kiểm tra CSRF protection trên mọi form
- [ ] Kiểm tra sanitize input
- [ ] Đảm bảo includes/ không truy cập trực tiếp được
- [ ] Test caching headers (DevTools > Network > check cache headers)
- [ ] Test GZIP compression
- [ ] Kiểm tra security headers (DevTools > Network > Response Headers)

### Cấu trúc chạy Laragon
```
C:/laragon/www/
└── {project-name}/
    ├── index.php
    ├── [pages].php
    ├── .htaccess
    ├── 404.php
    ├── 500.php
    ├── includes/
    ├── assets/
    └── logs/         <- Tạo thư mục này cho production
```

Mở trình duyệt: `http://localhost/{project-name}/`
