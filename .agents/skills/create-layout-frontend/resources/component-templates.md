# Component Library & CMS-Ready Patterns

Tài liệu tham khảo cho kiến trúc component và cấu trúc CMS. AI đọc file này khi cần tạo components và data patterns.

---

## 1. Component Architecture

### Nguyên tắc
- Mỗi component là 1 file PHP trong `includes/components/`
- Component nhận data qua **tham số hàm** hoặc **biến PHP trước include**
- Component phải tự chứa (self-contained): HTML + Tailwind classes
- Không hardcode data — mọi nội dung truyền từ bên ngoài
- Component phải hỗ trợ dark mode và accessibility

### Cấu trúc Component

```php
<?php
/**
 * Component: [Component Name]
 * Description: [Brief description]
 *
 * @param array $data Component data
 * @param array $options Optional configuration
 *
 * Usage:
 *   <?php render_component_name($data, $options); ?>
 */

function render_component_name($data, $options = []) {
    // Default options
    $defaults = [
        'variant' => 'default', // 'default' | 'compact' | 'large'
        'show_cta' => true,
        'animate' => true,
    ];
    $opts = array_merge($defaults, $options);

    // Guard clause
    if (empty($data)) return;
    ?>

    <div class="component-wrapper <?= $opts['animate'] ? 'reveal' : '' ?>">
        <!-- Component HTML here -->
    </div>

    <?php
}
?>
```

---

## 2. Component Registry Per Theme

### Universal Components (mọi theme đều dùng)

| Component | File | Usage |
|---|---|---|
| Hero Section | `hero-section.php` | Homepage hero with CTA |
| Contact Form | `contact-form.php` | Contact/booking/enrollment forms |
| Testimonial Slider | `testimonial-slider.php` | Customer/student testimonials |
| Stats Counter | `stats-counter.php` | Animated number counters |
| Breadcrumbs | `breadcrumbs.php` | Breadcrumb navigation |
| CTA Banner | `cta-banner.php` | Call-to-action sections |
| Newsletter | `newsletter-form.php` | Email subscription |
| Social Links | `social-links.php` | Social media icons |

### Theme-Specific Components

| Theme | Components |
|---|---|
| 🛍️ Ecommerce | `card-product.php`, `cart-sidebar.php`, `filter-sidebar.php`, `flash-sale.php`, `mega-menu.php` |
| 🏢 Corporate | `card-service.php`, `card-team.php`, `card-project.php`, `client-marquee.php`, `timeline.php` |
| 🏠 Real Estate | `card-property.php`, `search-filter.php`, `agent-card.php`, `map-embed.php`, `gallery-lightbox.php` |
| 📝 Blog | `card-post.php`, `sidebar-widget.php`, `author-bio.php`, `reading-progress.php`, `toc.php` |
| ✈️ Travel | `card-tour.php`, `card-destination.php`, `itinerary-accordion.php`, `booking-sidebar.php` |
| 🍽️ Restaurant | `card-menu-item.php`, `reservation-form.php`, `chef-card.php`, `hours-widget.php`, `masonry-gallery.php` |
| 💼 Portfolio | `project-card.php`, `skill-bars.php`, `experience-timeline.php`, `dot-navigation.php` |
| 🎓 Education | `card-course.php`, `curriculum-accordion.php`, `instructor-card.php`, `enrollment-sidebar.php` |

---

## 3. Component Examples

### 3.1 Hero Section

```php
<?php
function render_hero($data, $options = []) {
    $defaults = [
        'height' => 'min-h-[70vh]',
        'overlay' => true,
        'parallax' => false,
        'alignment' => 'center', // 'left' | 'center' | 'right'
    ];
    $opts = array_merge($defaults, $options);

    $align_classes = [
        'left' => 'text-left items-start',
        'center' => 'text-center items-center',
        'right' => 'text-right items-end',
    ];
    $align = $align_classes[$opts['alignment']];
    ?>

    <section class="relative <?= $opts['height'] ?> flex items-center <?= $opts['parallax'] ? 'parallax-section' : '' ?>" aria-label="<?= htmlspecialchars($data['title']) ?>">
        <!-- Background -->
        <?php if ($opts['parallax']): ?>
            <img src="<?= htmlspecialchars($data['image']) ?>" alt="" class="parallax-bg" data-speed="0.5" aria-hidden="true">
        <?php else: ?>
            <div class="absolute inset-0">
                <img src="<?= htmlspecialchars($data['image']) ?>" alt="" class="w-full h-full object-cover" aria-hidden="true" fetchpriority="high">
            </div>
        <?php endif; ?>

        <!-- Overlay -->
        <?php if ($opts['overlay']): ?>
            <div class="absolute inset-0 bg-gradient-to-r <?= $data['gradient'] ?? 'from-black/70 to-black/30' ?>" aria-hidden="true"></div>
        <?php endif; ?>

        <!-- Content -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="max-w-2xl <?= $align ?> flex flex-col gap-4 <?= $opts['alignment'] === 'center' ? 'mx-auto' : '' ?>">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white leading-tight reveal">
                    <?= htmlspecialchars($data['title']) ?>
                </h1>
                <p class="text-lg md:text-xl text-white/80 reveal">
                    <?= htmlspecialchars($data['subtitle']) ?>
                </p>
                <?php if (!empty($data['cta_text'])): ?>
                    <div class="flex flex-wrap gap-4 reveal <?= $opts['alignment'] === 'center' ? 'justify-center' : '' ?>">
                        <a href="<?= htmlspecialchars($data['cta_url']) ?>" class="btn-primary text-lg px-8 py-4">
                            <?= htmlspecialchars($data['cta_text']) ?>
                        </a>
                        <?php if (!empty($data['cta2_text'])): ?>
                            <a href="<?= htmlspecialchars($data['cta2_url']) ?>" class="btn-secondary text-lg px-8 py-4 border-white text-white hover:bg-white hover:text-gray-900">
                                <?= htmlspecialchars($data['cta2_text']) ?>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php
}
?>
```

### 3.2 Stats Counter

```php
<?php
function render_stats_counter($stats, $options = []) {
    $defaults = ['bg' => 'bg-primary', 'columns' => 4];
    $opts = array_merge($defaults, $options);
    ?>

    <section class="<?= $opts['bg'] ?> py-16" aria-label="Thống kê">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-<?= $opts['columns'] ?> gap-8">
                <?php foreach ($stats as $stat): ?>
                    <div class="text-center reveal">
                        <div
                            class="text-4xl md:text-5xl font-bold text-white mb-2 counter-value"
                            data-counter="<?= $stat['value'] ?>"
                            data-suffix="<?= $stat['suffix'] ?? '' ?>"
                            data-prefix="<?= $stat['prefix'] ?? '' ?>"
                            data-duration="2000"
                        >
                            0
                        </div>
                        <p class="text-white/80 text-sm md:text-base"><?= htmlspecialchars($stat['label']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php
}

// Usage:
// render_stats_counter([
//     ['value' => 10000, 'suffix' => '+', 'label' => 'Khách hàng'],
//     ['value' => 500, 'suffix' => '+', 'label' => 'Dự án'],
//     ['value' => 15, 'suffix' => '', 'label' => 'Năm kinh nghiệm'],
//     ['value' => 50, 'suffix' => '+', 'label' => 'Giải thưởng'],
// ]);
?>
```

### 3.3 Testimonial Slider

```php
<?php
function render_testimonials($testimonials, $options = []) {
    $id = 'testimonial-' . uniqid();
    ?>

    <section class="py-16 bg-gray-50 dark:bg-gray-800/50" aria-label="Nhận xét từ khách hàng" aria-roledescription="carousel">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-12 reveal">Khách hàng nói gì</h2>

            <div class="relative" id="<?= $id ?>">
                <div aria-live="polite">
                    <?php foreach ($testimonials as $i => $t): ?>
                        <div
                            class="testimonial-slide <?= $i === 0 ? '' : 'hidden' ?>"
                            role="group"
                            aria-roledescription="slide"
                            aria-label="Nhận xét <?= $i + 1 ?> trên <?= count($testimonials) ?>"
                        >
                            <blockquote class="mb-6">
                                <p class="text-xl text-gray-700 dark:text-gray-300 italic leading-relaxed">
                                    "<?= htmlspecialchars($t['content']) ?>"
                                </p>
                            </blockquote>
                            <div class="flex items-center justify-center gap-4">
                                <img
                                    src="<?= htmlspecialchars($t['avatar']) ?>"
                                    alt="<?= htmlspecialchars($t['name']) ?>"
                                    class="w-12 h-12 rounded-full object-cover no-dark-filter"
                                    loading="lazy" width="48" height="48"
                                >
                                <div class="text-left">
                                    <cite class="not-italic font-semibold text-gray-900 dark:text-white">
                                        <?= htmlspecialchars($t['name']) ?>
                                    </cite>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        <?= htmlspecialchars($t['title']) ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Navigation dots -->
                <div class="flex justify-center gap-2 mt-8" role="tablist" aria-label="Chọn nhận xét">
                    <?php foreach ($testimonials as $i => $t): ?>
                        <button
                            class="w-3 h-3 rounded-full transition-colors <?= $i === 0 ? 'bg-primary' : 'bg-gray-300 dark:bg-gray-600' ?>"
                            role="tab"
                            aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"
                            aria-label="Nhận xét <?= $i + 1 ?>"
                            onclick="showTestimonial('<?= $id ?>', <?= $i ?>)"
                        ></button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <?php
}
?>
```

---

## 4. CMS-Ready Data Patterns

### 4.1 Database Schema Hints

Khi website cần kết nối database, sử dụng cấu trúc này:

```sql
-- Universal tables
CREATE TABLE settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE pages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255),
    slug VARCHAR(255) UNIQUE,
    content LONGTEXT,
    meta_title VARCHAR(255),
    meta_description TEXT,
    status ENUM('draft', 'published', 'archived') DEFAULT 'published',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Theme 1: Ecommerce
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255),
    slug VARCHAR(255) UNIQUE,
    description TEXT,
    price DECIMAL(12,0),
    original_price DECIMAL(12,0),
    category_id INT,
    image VARCHAR(500),
    stock INT DEFAULT 0,
    rating DECIMAL(2,1) DEFAULT 0,
    review_count INT DEFAULT 0,
    badge ENUM('hot', 'new', 'bestseller', 'sale') NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100),
    slug VARCHAR(100) UNIQUE,
    icon VARCHAR(10),
    parent_id INT NULL,
    sort_order INT DEFAULT 0
);

-- Theme 2: Corporate
CREATE TABLE services (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255),
    description TEXT,
    icon VARCHAR(50),
    sort_order INT DEFAULT 0
);

CREATE TABLE team_members (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255),
    title VARCHAR(255),
    bio TEXT,
    photo VARCHAR(500),
    social_links JSON,
    sort_order INT DEFAULT 0
);

-- Theme 6: Restaurant
CREATE TABLE menu_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255),
    description TEXT,
    price DECIMAL(10,0),
    category ENUM('khai_vi', 'mon_chinh', 'trang_mieng', 'do_uong'),
    image VARCHAR(500),
    badges JSON, -- ['Cay', 'Bestseller', 'Vegetarian']
    available BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0
);

-- Theme 8: Education
CREATE TABLE courses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255),
    slug VARCHAR(255) UNIQUE,
    description TEXT,
    instructor_id INT,
    duration_hours INT,
    lesson_count INT,
    level ENUM('beginner', 'intermediate', 'advanced'),
    price DECIMAL(10,0),
    rating DECIMAL(2,1) DEFAULT 0,
    student_count INT DEFAULT 0,
    image VARCHAR(500),
    curriculum JSON, -- [{chapter: '', lessons: ['']}]
    status ENUM('draft', 'published') DEFAULT 'published',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 4.2 Admin Panel Structure (gợi ý)

```
admin/
├── index.php              <- Dashboard
├── login.php              <- Admin login
├── includes/
│   ├── auth.php           <- Authentication
│   ├── admin-header.php
│   └── admin-footer.php
├── pages/
│   ├── products.php       <- CRUD danh sách
│   ├── product-form.php   <- Add/Edit form
│   ├── categories.php
│   ├── settings.php       <- Site settings
│   └── media.php          <- Upload images
└── assets/
    └── css/admin.css
```

### 4.3 CRUD Helper Pattern

```php
<?php
// Simple CRUD helper (no framework dependency)
class SimpleDB {
    private $pdo;

    public function __construct() {
        $this->pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER, DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }

    public function getAll($table, $where = '', $params = [], $order = 'id DESC', $limit = null) {
        $sql = "SELECT * FROM {$table}";
        if ($where) $sql .= " WHERE {$where}";
        $sql .= " ORDER BY {$order}";
        if ($limit) $sql .= " LIMIT {$limit}";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($table, $id) {
        $stmt = $this->pdo->prepare("SELECT * FROM {$table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insert($table, $data) {
        $keys = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $stmt = $this->pdo->prepare("INSERT INTO {$table} ({$keys}) VALUES ({$placeholders})");
        $stmt->execute(array_values($data));
        return $this->pdo->lastInsertId();
    }

    public function update($table, $id, $data) {
        $set = implode(' = ?, ', array_keys($data)) . ' = ?';
        $stmt = $this->pdo->prepare("UPDATE {$table} SET {$set} WHERE id = ?");
        $stmt->execute([...array_values($data), $id]);
        return $stmt->rowCount();
    }

    public function delete($table, $id) {
        $stmt = $this->pdo->prepare("DELETE FROM {$table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->rowCount();
    }
}
?>
```

---

## 5. Multi-Language Data Pattern

### Cấu trúc i18n mở rộng

```php
<?php
// File: includes/lang/vi.php
return [
    // Navigation
    'nav.home' => 'Trang chủ',
    'nav.products' => 'Sản phẩm',
    'nav.about' => 'Giới thiệu',
    'nav.contact' => 'Liên hệ',

    // Product
    'product.add_to_cart' => 'Thêm vào giỏ',
    'product.buy_now' => 'Mua ngay',
    'product.in_stock' => 'Còn hàng',
    'product.out_of_stock' => 'Hết hàng',
    'product.reviews' => '{count} đánh giá',

    // Form
    'form.name' => 'Họ và tên',
    'form.email' => 'Email',
    'form.phone' => 'Số điện thoại',
    'form.message' => 'Nội dung',
    'form.submit' => 'Gửi',
    'form.required' => 'Trường bắt buộc',

    // Common
    'common.read_more' => 'Xem thêm',
    'common.view_all' => 'Xem tất cả',
    'common.back' => 'Quay lại',
    'common.loading' => 'Đang tải...',
];

// File: includes/lang/en.php
return [
    'nav.home' => 'Home',
    'nav.products' => 'Products',
    // ...
];

// Translation loader
function load_translations($lang) {
    $file = __DIR__ . "/lang/{$lang}.php";
    if (file_exists($file)) {
        return require $file;
    }
    return require __DIR__ . '/lang/vi.php'; // fallback
}

// Enhanced translation function with parameters
function __($key, $params = []) {
    static $strings = null;
    if ($strings === null) {
        $strings = load_translations(get_lang());
    }
    $text = $strings[$key] ?? $key;
    foreach ($params as $k => $v) {
        $text = str_replace('{' . $k . '}', $v, $text);
    }
    return $text;
}

// Usage: __('product.reviews', ['count' => 128])
// Output: "128 đánh giá"
?>
```
