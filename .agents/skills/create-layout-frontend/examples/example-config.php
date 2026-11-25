<?php
/**
 * EXAMPLE CONFIG.PHP — Mẫu tham khảo cho theme Ecommerce
 * AI dùng file này làm mẫu khi generate config.php cho mọi theme
 */

session_start();

// ===== ENVIRONMENT =====
define('ENVIRONMENT', 'development'); // 'development' | 'staging' | 'production'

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
    ? 'https://shopviet.com'
    : 'http://localhost/' . basename(dirname(__DIR__))
);
define('SITE_EMAIL', 'lienhe@shopviet.com');
define('SITE_PHONE', '0912 345 678');
define('SITE_ADDRESS', '123 Nguyễn Huệ, Quận 1, TP. Hồ Chí Minh');

// ===== THEME COLORS =====
define('COLOR_PRIMARY', '#1a73e8');
define('COLOR_PRIMARY_DARK', '#1557b0');
define('COLOR_PRIMARY_LIGHT', '#e8f0fe');
define('COLOR_ACCENT', '#ff6b35');
define('COLOR_SUCCESS', '#00b14f');
define('COLOR_DANGER', '#ee4d2d');

// ===== I18N — MULTI-LANGUAGE SUPPORT =====
define('DEFAULT_LANG', 'vi');
define('SUPPORTED_LANGS', ['vi', 'en']);

// Get current language
function get_lang() {
    return $_GET['lang'] ?? $_SESSION['lang'] ?? $_COOKIE['lang'] ?? DEFAULT_LANG;
}

// Set current language
function set_lang($lang) {
    if (in_array($lang, SUPPORTED_LANGS)) {
        $_SESSION['lang'] = $lang;
        setcookie('lang', $lang, time() + 86400 * 365, '/');
    }
}

// Process language change
if (isset($_GET['lang'])) {
    set_lang($_GET['lang']);
}

// Translation strings
$translations = [
    'vi' => [
        'home' => 'Trang chủ',
        'products' => 'Sản phẩm',
        'cart' => 'Giỏ hàng',
        'search' => 'Tìm kiếm',
        'search_placeholder' => 'Tìm kiếm sản phẩm...',
        'add_to_cart' => 'Thêm vào giỏ',
        'buy_now' => 'Mua ngay',
        'view_detail' => 'Xem chi tiết',
        'price' => 'Giá',
        'original_price' => 'Giá gốc',
        'discount' => 'Giảm giá',
        'in_stock' => 'Còn hàng',
        'out_of_stock' => 'Hết hàng',
        'rating' => 'đánh giá',
        'reviews' => 'nhận xét',
        'categories' => 'Danh mục',
        'flash_sale' => 'Flash Sale',
        'featured' => 'Nổi bật',
        'new_arrival' => 'Hàng mới về',
        'best_seller' => 'Bán chạy',
        'contact' => 'Liên hệ',
        'about' => 'Giới thiệu',
        'footer_desc' => 'Mua sắm thông minh - Giá tốt mỗi ngày',
        'follow_us' => 'Theo dõi chúng tôi',
        'newsletter' => 'Đăng ký nhận tin',
        'newsletter_placeholder' => 'Nhập email của bạn',
        'subscribe' => 'Đăng ký',
        'all_rights' => 'Bản quyền thuộc về',
        'dark_mode' => 'Chế độ tối',
        'light_mode' => 'Chế độ sáng',
        'back_to_top' => 'Về đầu trang',
        'page_not_found' => 'Trang không tồn tại',
        'breadcrumb_home' => 'Trang chủ',
    ],
    'en' => [
        'home' => 'Home',
        'products' => 'Products',
        'cart' => 'Cart',
        'search' => 'Search',
        'search_placeholder' => 'Search products...',
        'add_to_cart' => 'Add to Cart',
        'buy_now' => 'Buy Now',
        'view_detail' => 'View Detail',
        'price' => 'Price',
        'original_price' => 'Original Price',
        'discount' => 'Discount',
        'in_stock' => 'In Stock',
        'out_of_stock' => 'Out of Stock',
        'rating' => 'rating',
        'reviews' => 'reviews',
        'categories' => 'Categories',
        'flash_sale' => 'Flash Sale',
        'featured' => 'Featured',
        'new_arrival' => 'New Arrival',
        'best_seller' => 'Best Seller',
        'contact' => 'Contact',
        'about' => 'About',
        'footer_desc' => 'Smart Shopping - Best Deals Every Day',
        'follow_us' => 'Follow Us',
        'newsletter' => 'Subscribe to Newsletter',
        'newsletter_placeholder' => 'Enter your email',
        'subscribe' => 'Subscribe',
        'all_rights' => 'All rights reserved by',
        'dark_mode' => 'Dark Mode',
        'light_mode' => 'Light Mode',
        'back_to_top' => 'Back to Top',
        'page_not_found' => 'Page Not Found',
        'breadcrumb_home' => 'Home',
    ],
];

// Translation helper
function __($key) {
    global $translations;
    $lang = get_lang();
    return $translations[$lang][$key] ?? $translations['vi'][$key] ?? $key;
}

// ===== DARK MODE =====
function get_theme_mode() {
    return $_COOKIE['theme'] ?? 'light';
}

function get_dark_class() {
    return get_theme_mode() === 'dark' ? 'dark' : '';
}

// ===== NAVIGATION =====
$nav_items = [
    ['name' => __('home'), 'url' => 'index.php', 'icon' => '🏠'],
    ['name' => __('products'), 'url' => 'products.php', 'icon' => '🛍️'],
    ['name' => __('categories'), 'url' => '#categories', 'icon' => '📦'],
    ['name' => __('about'), 'url' => 'about.php', 'icon' => 'ℹ️'],
    ['name' => __('contact'), 'url' => 'contact.php', 'icon' => '📞'],
];

// ===== CATEGORIES =====
$categories = [
    ['id' => 1, 'name' => 'Điện thoại', 'icon' => '📱', 'slug' => 'dien-thoai', 'count' => 45],
    ['id' => 2, 'name' => 'Laptop', 'icon' => '💻', 'slug' => 'laptop', 'count' => 32],
    ['id' => 3, 'name' => 'Tai nghe', 'icon' => '🎧', 'slug' => 'tai-nghe', 'count' => 28],
    ['id' => 4, 'name' => 'Đồng hồ', 'icon' => '⌚', 'slug' => 'dong-ho', 'count' => 19],
    ['id' => 5, 'name' => 'Máy ảnh', 'icon' => '📷', 'slug' => 'may-anh', 'count' => 15],
    ['id' => 6, 'name' => 'Phụ kiện', 'icon' => '🔌', 'slug' => 'phu-kien', 'count' => 67],
    ['id' => 7, 'name' => 'Loa', 'icon' => '🔊', 'slug' => 'loa', 'count' => 22],
    ['id' => 8, 'name' => 'Gaming', 'icon' => '🎮', 'slug' => 'gaming', 'count' => 38],
];

// ===== PRODUCTS =====
$products = [
    [
        'id' => 1,
        'name' => 'Tai nghe Bluetooth Pro Max',
        'slug' => 'tai-nghe-bluetooth-pro-max',
        'price' => 1290000,
        'original_price' => 1720000,
        'discount_pct' => 25,
        'image' => 'https://picsum.photos/400/400?random=101',
        'images' => [
            'https://picsum.photos/800/800?random=101',
            'https://picsum.photos/800/800?random=102',
            'https://picsum.photos/800/800?random=103',
        ],
        'category' => 'Tai nghe',
        'category_id' => 3,
        'rating' => 4.5,
        'review_count' => 128,
        'stock' => 45,
        'badge' => 'hot',
        'description' => 'Tai nghe không dây chống ồn chủ động ANC, pin 40 giờ, kết nối Bluetooth 5.3, âm thanh Hi-Res Audio.',
        'specs' => [
            'Kết nối' => 'Bluetooth 5.3',
            'Pin' => '40 giờ',
            'Chống ồn' => 'ANC chủ động',
            'Trọng lượng' => '250g',
        ],
    ],
    [
        'id' => 2,
        'name' => 'Laptop UltraBook Pro 14',
        'slug' => 'laptop-ultrabook-pro-14',
        'price' => 15990000,
        'original_price' => 19990000,
        'discount_pct' => 20,
        'image' => 'https://picsum.photos/400/400?random=201',
        'images' => [
            'https://picsum.photos/800/800?random=201',
            'https://picsum.photos/800/800?random=202',
        ],
        'category' => 'Laptop',
        'category_id' => 2,
        'rating' => 4.8,
        'review_count' => 256,
        'stock' => 12,
        'badge' => 'bestseller',
        'description' => 'Laptop siêu mỏng nhẹ, màn hình 14 inch 2K OLED, chip M3, RAM 16GB, SSD 512GB.',
        'specs' => [
            'Màn hình' => '14 inch 2K OLED',
            'CPU' => 'M3 Pro',
            'RAM' => '16GB',
            'SSD' => '512GB',
        ],
    ],
    [
        'id' => 3,
        'name' => 'Đồng hồ thông minh Galaxy Watch 7',
        'slug' => 'dong-ho-galaxy-watch-7',
        'price' => 5490000,
        'original_price' => 6990000,
        'discount_pct' => 21,
        'image' => 'https://picsum.photos/400/400?random=301',
        'images' => [],
        'category' => 'Đồng hồ',
        'category_id' => 4,
        'rating' => 4.3,
        'review_count' => 89,
        'stock' => 28,
        'badge' => 'new',
        'description' => 'Đồng hồ thông minh theo dõi sức khỏe toàn diện, GPS tích hợp, chống nước 5ATM.',
        'specs' => [
            'Màn hình' => '1.4 inch AMOLED',
            'Pin' => '2 ngày',
            'Chống nước' => '5ATM',
            'Cảm biến' => 'Nhịp tim, SpO2, GPS',
        ],
    ],
    // ... thêm 9+ sản phẩm tương tự
];

// ===== HERO BANNERS =====
$hero_banners = [
    [
        'title' => 'Flash Sale Mùa Hè',
        'subtitle' => 'Giảm đến 50% toàn bộ phụ kiện công nghệ',
        'image' => 'https://picsum.photos/1200/600?random=901',
        'cta_text' => 'Mua ngay',
        'cta_url' => 'products.php?sale=true',
        'gradient' => 'from-blue-600 to-purple-600',
    ],
    [
        'title' => 'Laptop Mới Về',
        'subtitle' => 'Hiệu năng đỉnh cao - Giá tốt nhất thị trường',
        'image' => 'https://picsum.photos/1200/600?random=902',
        'cta_text' => 'Khám phá',
        'cta_url' => 'products.php?category=laptop',
        'gradient' => 'from-emerald-600 to-teal-600',
    ],
    [
        'title' => 'Phụ Kiện Gaming',
        'subtitle' => 'Trang bị cho chiến thắng',
        'image' => 'https://picsum.photos/1200/600?random=903',
        'cta_text' => 'Xem ngay',
        'cta_url' => 'products.php?category=gaming',
        'gradient' => 'from-red-600 to-orange-600',
    ],
];

// ===== FLASH SALE CONFIG =====
$flash_sale = [
    'end_time' => date('Y-m-d', strtotime('+1 day')) . 'T23:59:59',
    'product_ids' => [1, 2, 3],
];

// ===== SOCIAL LINKS =====
$social_links = [
    ['name' => 'Facebook', 'url' => 'https://facebook.com/shopviet', 'icon' => 'facebook'],
    ['name' => 'Instagram', 'url' => 'https://instagram.com/shopviet', 'icon' => 'instagram'],
    ['name' => 'YouTube', 'url' => 'https://youtube.com/shopviet', 'icon' => 'youtube'],
    ['name' => 'TikTok', 'url' => 'https://tiktok.com/@shopviet', 'icon' => 'tiktok'],
    ['name' => 'Zalo', 'url' => 'https://zalo.me/shopviet', 'icon' => 'zalo'],
];

// ===== PAYMENT METHODS =====
$payment_methods = ['VISA', 'MasterCard', 'MoMo', 'VNPay', 'ZaloPay', 'COD'];

// ===== SITEMAP PAGES =====
$sitemap_pages = [
    ['url' => '', 'lastmod' => date('Y-m-d'), 'priority' => '1.0', 'changefreq' => 'daily'],
    ['url' => 'products.php', 'lastmod' => date('Y-m-d'), 'priority' => '0.9', 'changefreq' => 'daily'],
    ['url' => 'about.php', 'lastmod' => '2026-01-01', 'priority' => '0.7', 'changefreq' => 'monthly'],
    ['url' => 'contact.php', 'lastmod' => '2026-01-01', 'priority' => '0.7', 'changefreq' => 'monthly'],
];

// ===== SCHEMA DATA (for current page) =====
$schema_data = [
    '@context' => 'https://schema.org',
    '@type' => 'WebSite',
    'name' => SITE_NAME,
    'url' => SITE_URL,
    'description' => SITE_TAGLINE,
    'potentialAction' => [
        '@type' => 'SearchAction',
        'target' => SITE_URL . '/search.php?q={search_term_string}',
        'query-input' => 'required name=search_term_string',
    ],
];

// ===== INCLUDE HELPER FUNCTIONS =====
require_once __DIR__ . '/functions.php';
