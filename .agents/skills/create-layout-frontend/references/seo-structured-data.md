# SEO & Structured Data Reference

Tài liệu tham khảo cho SEO nâng cao. Mọi page phải apply các pattern trong file này.

---

## 1. Meta Tags Template

### Open Graph (Facebook / Zalo)

```html
<!-- Open Graph -->
<meta property="og:title" content="[Page Title]">
<meta property="og:description" content="[Page description - 155 chars max]">
<meta property="og:image" content="[Full URL to image - min 1200x630]">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:url" content="[Full canonical URL]">
<meta property="og:type" content="website"> <!-- or article, product, etc -->
<meta property="og:locale" content="vi_VN">
<meta property="og:site_name" content="<?= SITE_NAME ?>">
```

### Twitter Card

```html
<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="[Page Title]">
<meta name="twitter:description" content="[Page description]">
<meta name="twitter:image" content="[Full URL to image]">
```

### Canonical & Alternate

```html
<link rel="canonical" href="<?= SITE_URL . $_SERVER['REQUEST_URI'] ?>">
```

---

## 2. Breadcrumbs

### HTML Pattern

```php
<nav aria-label="Breadcrumb" class="text-sm text-gray-500 dark:text-gray-400 mb-4">
    <ol class="flex items-center gap-2" itemscope itemtype="https://schema.org/BreadcrumbList">
        <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
            <a itemprop="item" href="/" class="hover:text-primary">
                <span itemprop="name">Trang chủ</span>
            </a>
            <meta itemprop="position" content="1">
        </li>
        <li class="text-gray-300">/</li>
        <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
            <a itemprop="item" href="/products.php" class="hover:text-primary">
                <span itemprop="name">Sản phẩm</span>
            </a>
            <meta itemprop="position" content="2">
        </li>
        <li class="text-gray-300">/</li>
        <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
            <span itemprop="name" class="text-gray-900 dark:text-white font-medium">[Current Page]</span>
            <meta itemprop="position" content="3">
        </li>
    </ol>
</nav>
```

---

## 3. Schema.org JSON-LD Per Theme

### Theme 1 — Ecommerce: Product + ItemList

```json
// Product page
{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Tai nghe Bluetooth Pro Max",
    "description": "Tai nghe không dây chống ồn chủ động, pin 40 giờ",
    "image": "https://example.com/images/product.jpg",
    "brand": { "@type": "Brand", "name": "ShopViet" },
    "offers": {
        "@type": "Offer",
        "price": "1290000",
        "priceCurrency": "VND",
        "availability": "https://schema.org/InStock",
        "url": "https://example.com/product-detail.php?id=1"
    },
    "aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "4.5",
        "reviewCount": "128"
    }
}

// Product listing page
{
    "@context": "https://schema.org",
    "@type": "ItemList",
    "name": "Sản phẩm nổi bật",
    "numberOfItems": 12,
    "itemListElement": [
        {
            "@type": "ListItem",
            "position": 1,
            "item": {
                "@type": "Product",
                "name": "Tai nghe Bluetooth Pro Max",
                "url": "https://example.com/product-detail.php?id=1"
            }
        }
    ]
}
```

### Theme 2 — Corporate: Organization

```json
{
    "@context": "https://schema.org",
    "@type": "Organization",
    "name": "Vina Solutions",
    "description": "Đối tác tin cậy - Giải pháp toàn diện",
    "url": "https://example.com",
    "logo": "https://example.com/assets/images/logo.png",
    "foundingDate": "2015",
    "numberOfEmployees": { "@type": "QuantitativeValue", "value": "150" },
    "address": {
        "@type": "PostalAddress",
        "streetAddress": "123 Nguyễn Huệ",
        "addressLocality": "Quận 1",
        "addressRegion": "TP. Hồ Chí Minh",
        "postalCode": "700000",
        "addressCountry": "VN"
    },
    "contactPoint": {
        "@type": "ContactPoint",
        "telephone": "+84-912-345-678",
        "contactType": "sales",
        "availableLanguage": "Vietnamese"
    },
    "sameAs": [
        "https://facebook.com/vinasolutions",
        "https://linkedin.com/company/vinasolutions"
    ]
}
```

### Theme 3 — Real Estate: RealEstateListing

```json
{
    "@context": "https://schema.org",
    "@type": "RealEstateListing",
    "name": "Căn hộ cao cấp Quận 7 - 3 phòng ngủ",
    "description": "Căn hộ 85m² view sông, full nội thất cao cấp",
    "url": "https://example.com/property-detail.php?id=1",
    "image": "https://example.com/images/property.jpg",
    "datePosted": "2026-07-15",
    "offers": {
        "@type": "Offer",
        "price": "3500000000",
        "priceCurrency": "VND"
    },
    "address": {
        "@type": "PostalAddress",
        "addressLocality": "Quận 7",
        "addressRegion": "TP. Hồ Chí Minh",
        "addressCountry": "VN"
    },
    "floorSize": {
        "@type": "QuantitativeValue",
        "value": "85",
        "unitCode": "MTK"
    },
    "numberOfRooms": 3,
    "numberOfBathroomsTotal": 2
}
```

### Theme 4 — Blog: Article + BlogPosting

```json
{
    "@context": "https://schema.org",
    "@type": "BlogPosting",
    "headline": "10 xu hướng công nghệ nổi bật năm 2026",
    "description": "Tổng hợp những xu hướng công nghệ đáng chú ý nhất",
    "image": "https://example.com/images/article.jpg",
    "datePublished": "2026-07-15",
    "dateModified": "2026-07-18",
    "author": {
        "@type": "Person",
        "name": "Nguyễn Văn An",
        "url": "https://example.com/author/nguyen-van-an"
    },
    "publisher": {
        "@type": "Organization",
        "name": "VietInsight",
        "logo": { "@type": "ImageObject", "url": "https://example.com/logo.png" }
    },
    "wordCount": "2500",
    "articleSection": "Công nghệ",
    "keywords": ["AI", "công nghệ", "xu hướng 2026"]
}
```

### Theme 5 — Travel: TouristTrip

```json
{
    "@context": "https://schema.org",
    "@type": "TouristTrip",
    "name": "Tour Phú Quốc 4 ngày 3 đêm",
    "description": "Khám phá đảo ngọc với lịch trình hấp dẫn",
    "image": "https://example.com/images/tour.jpg",
    "touristType": "Gia đình",
    "itinerary": {
        "@type": "ItemList",
        "numberOfItems": 4,
        "itemListElement": [
            {
                "@type": "ListItem",
                "position": 1,
                "name": "Ngày 1: Đón sân bay - Check-in resort"
            }
        ]
    },
    "offers": {
        "@type": "Offer",
        "price": "5990000",
        "priceCurrency": "VND",
        "validFrom": "2026-07-01"
    },
    "provider": {
        "@type": "TravelAgency",
        "name": "VietTravel"
    }
}
```

### Theme 6 — Restaurant: Restaurant + Menu

```json
{
    "@context": "https://schema.org",
    "@type": "Restaurant",
    "name": "Phố Bếp",
    "description": "Hương vị truyền thống - Không gian hiện đại",
    "image": "https://example.com/images/restaurant.jpg",
    "servesCuisine": "Ẩm thực Việt Nam",
    "priceRange": "$$",
    "address": {
        "@type": "PostalAddress",
        "streetAddress": "456 Lê Lợi",
        "addressLocality": "Quận 1",
        "addressRegion": "TP. Hồ Chí Minh",
        "addressCountry": "VN"
    },
    "telephone": "+84-912-345-678",
    "openingHoursSpecification": [
        {
            "@type": "OpeningHoursSpecification",
            "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday"],
            "opens": "10:00",
            "closes": "22:00"
        },
        {
            "@type": "OpeningHoursSpecification",
            "dayOfWeek": ["Saturday","Sunday"],
            "opens": "09:00",
            "closes": "23:00"
        }
    ],
    "hasMenu": {
        "@type": "Menu",
        "hasMenuSection": [
            {
                "@type": "MenuSection",
                "name": "Khai vị",
                "hasMenuItem": [
                    {
                        "@type": "MenuItem",
                        "name": "Gỏi cuốn tôm thịt",
                        "description": "Gỏi cuốn tươi với tôm, thịt, rau sống",
                        "offers": { "@type": "Offer", "price": "65000", "priceCurrency": "VND" }
                    }
                ]
            }
        ]
    },
    "aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "4.7",
        "reviewCount": "256"
    }
}
```

### Theme 7 — Portfolio: Person + CreativeWork

```json
// Person schema
{
    "@context": "https://schema.org",
    "@type": "Person",
    "name": "Nguyễn Văn An",
    "jobTitle": "Full-stack Developer & UI Designer",
    "url": "https://example.com",
    "image": "https://example.com/images/avatar.jpg",
    "email": "an@example.com",
    "sameAs": [
        "https://github.com/nguyenvanan",
        "https://linkedin.com/in/nguyenvanan"
    ],
    "knowsAbout": ["JavaScript", "React", "Node.js", "UI/UX Design"],
    "alumniOf": {
        "@type": "EducationalOrganization",
        "name": "Đại học Bách Khoa TP.HCM"
    }
}

// Project schema
{
    "@context": "https://schema.org",
    "@type": "CreativeWork",
    "name": "EcomPro Dashboard",
    "description": "Dashboard quản lý bán hàng trực tuyến",
    "image": "https://example.com/images/project1.jpg",
    "url": "https://ecompro.example.com",
    "creator": { "@type": "Person", "name": "Nguyễn Văn An" },
    "dateCreated": "2026-03-15",
    "keywords": ["React", "Node.js", "MongoDB"]
}
```

### Theme 8 — Education: Course + EducationalOrganization

```json
// Platform
{
    "@context": "https://schema.org",
    "@type": "EducationalOrganization",
    "name": "EduViet Academy",
    "description": "Học thực chiến - Làm được ngay",
    "url": "https://example.com",
    "contactPoint": {
        "@type": "ContactPoint",
        "telephone": "+84-912-345-678",
        "contactType": "admissions"
    }
}

// Course
{
    "@context": "https://schema.org",
    "@type": "Course",
    "name": "Lập trình Web Full-stack 2026",
    "description": "Khóa học thực chiến từ zero đến hero",
    "provider": { "@type": "Organization", "name": "EduViet Academy" },
    "instructor": {
        "@type": "Person",
        "name": "Trần Minh Tuấn"
    },
    "hasCourseInstance": {
        "@type": "CourseInstance",
        "courseMode": "online",
        "startDate": "2026-08-01",
        "endDate": "2026-11-01"
    },
    "offers": {
        "@type": "Offer",
        "price": "2990000",
        "priceCurrency": "VND",
        "category": "Paid"
    },
    "aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "4.8",
        "reviewCount": "342"
    },
    "educationalLevel": "Beginner to Advanced",
    "numberOfCredits": "40",
    "timeRequired": "PT120H"
}
```

---

## 4. PHP Helper: Schema Generator

Thêm vào `includes/functions.php`:

```php
<?php
/**
 * Generate Schema.org JSON-LD
 * @param string $type Schema type
 * @param array $data Schema data
 * @return string JSON-LD script tag
 */
function render_schema($type, $data) {
    $schema = array_merge(['@context' => 'https://schema.org', '@type' => $type], $data);
    return '<script type="application/ld+json">' . "\n"
         . json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)
         . "\n" . '</script>';
}

/**
 * Generate Open Graph meta tags
 * @param array $og ['title', 'description', 'image', 'url', 'type']
 * @return string Meta tags HTML
 */
function render_og_tags($og) {
    $html = '';
    $defaults = ['type' => 'website', 'locale' => 'vi_VN', 'site_name' => SITE_NAME];
    $og = array_merge($defaults, $og);

    foreach ($og as $key => $value) {
        if ($value) {
            $html .= '<meta property="og:' . htmlspecialchars($key) . '" content="' . htmlspecialchars($value) . '">' . "\n    ";
        }
    }
    return $html;
}

/**
 * Render breadcrumbs with Schema.org markup
 * @param array $items [['name' => 'Trang chủ', 'url' => '/'], ['name' => 'Sản phẩm']]
 * @return string Breadcrumb HTML
 */
function render_breadcrumbs($items) {
    $html = '<nav aria-label="Breadcrumb" class="text-sm text-gray-500 dark:text-gray-400 mb-4">';
    $html .= '<ol class="flex items-center gap-2 flex-wrap" itemscope itemtype="https://schema.org/BreadcrumbList">';

    foreach ($items as $i => $item) {
        if ($i > 0) $html .= '<li class="text-gray-300 dark:text-gray-600">/</li>';

        $html .= '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';

        if (isset($item['url']) && $i < count($items) - 1) {
            $html .= '<a itemprop="item" href="' . htmlspecialchars($item['url']) . '" class="hover:text-primary transition-colors">';
            $html .= '<span itemprop="name">' . htmlspecialchars($item['name']) . '</span>';
            $html .= '</a>';
        } else {
            $html .= '<span itemprop="name" class="text-gray-900 dark:text-white font-medium">' . htmlspecialchars($item['name']) . '</span>';
        }

        $html .= '<meta itemprop="position" content="' . ($i + 1) . '">';
        $html .= '</li>';
    }

    $html .= '</ol></nav>';
    return $html;
}
?>
```

---

## 5. Sitemap Pattern

Thêm file `sitemap.php` (optional):

```php
<?php
header('Content-Type: application/xml; charset=utf-8');
include 'includes/config.php';

echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <?php foreach ($sitemap_pages as $page): ?>
    <url>
        <loc><?= SITE_URL ?>/<?= $page['url'] ?></loc>
        <lastmod><?= $page['lastmod'] ?></lastmod>
        <changefreq><?= $page['changefreq'] ?? 'weekly' ?></changefreq>
        <priority><?= $page['priority'] ?? '0.8' ?></priority>
    </url>
    <?php endforeach; ?>
</urlset>
```
