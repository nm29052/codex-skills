# Performance Optimization Reference

Tài liệu tham khảo cho tối ưu hiệu năng website. Apply tất cả rules vào mọi page.

---

## 1. Image Optimization

### Lazy Loading

```html
<!-- ALL images below-the-fold phải có loading="lazy" -->
<img
    src="image.jpg"
    alt="Mô tả bằng tiếng Việt"
    loading="lazy"
    width="400"
    height="300"
    decoding="async"
>

<!-- Hero/above-the-fold images: eager loading (default), add fetchpriority -->
<img
    src="hero.jpg"
    alt="Banner chính"
    fetchpriority="high"
    width="1200"
    height="600"
    decoding="async"
>
```

### CLS Prevention (Cumulative Layout Shift)

```html
<!-- ALWAYS specify width and height attributes on images -->
<img src="photo.jpg" alt="..." width="400" height="300" loading="lazy">

<!-- Aspect ratio container for responsive images -->
<div class="aspect-w-16 aspect-h-9">
    <img src="photo.jpg" alt="..." class="object-cover w-full h-full" loading="lazy">
</div>
```

### Image Sizing Guidelines

| Usage | Recommended Size | Format |
|---|---|---|
| Hero banner | 1200×600 or 1920×800 | WebP/JPEG |
| Product card | 400×400 or 600×600 | WebP/JPEG |
| Thumbnail | 200×200 or 300×200 | WebP/JPEG |
| Team/Avatar | 300×300 | WebP/JPEG |
| Gallery | 800×600 | WebP/JPEG |
| Logo | 200×60 (max) | SVG/PNG |

### Responsive Images (nếu cần)

```html
<picture>
    <source media="(max-width: 640px)" srcset="image-sm.webp" type="image/webp">
    <source media="(max-width: 1024px)" srcset="image-md.webp" type="image/webp">
    <source srcset="image-lg.webp" type="image/webp">
    <img src="image-lg.jpg" alt="..." loading="lazy" width="800" height="600">
</picture>
```

---

## 2. Font Optimization

### Preconnect & Preload

```html
<!-- Always preconnect to Google Fonts (đã có trong base template) -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<!-- Font display swap — prevents FOIT (Flash of Invisible Text) -->
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
```

### Font Loading Strategy

```css
/* Ensure font-display: swap is applied */
@font-face {
    font-family: 'Be Vietnam Pro';
    font-display: swap; /* Show fallback immediately, swap when loaded */
}

/* System font stack as fallback */
body {
    font-family: 'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}
```

### Font Weight Optimization
- Load **only needed weights**: 300, 400, 500, 600, 700 (skip 800 nếu không dùng)
- Mỗi weight thêm ~20KB download

---

## 3. CSS Optimization

### Critical CSS Inline

```html
<head>
    <!-- Inline critical CSS for above-the-fold content -->
    <style>
        /* Reset essentials */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Be Vietnam Pro', sans-serif; -webkit-font-smoothing: antialiased; }

        /* Header (always above fold) */
        .site-header {
            position: sticky; top: 0; z-index: 50;
            backdrop-filter: blur(12px);
            background: rgba(255,255,255,0.92);
        }

        /* Hero section skeleton */
        .hero { min-height: 60vh; position: relative; }
    </style>

    <!-- Defer non-critical CSS -->
    <link rel="stylesheet" href="assets/css/custom.css" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="assets/css/custom.css"></noscript>
</head>
```

### CSS Rules
- **Avoid @import** — use `<link>` tags instead
- **Minimize specificity** — prefer classes over nested selectors
- **Use CSS custom properties** — for theme colors (already in design-system.md)
- **Avoid layout thrashing** — use transform/opacity for animations (GPU accelerated)

---

## 4. JavaScript Optimization

### Defer & Async

```html
<!-- TailwindCSS CDN — must be render-blocking (in head) -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- Custom JS — defer to bottom of body -->
<script src="assets/js/main.js" defer></script>

<!-- Page-specific JS — inline at bottom -->
<script>
    // Page-specific code
</script>
```

### Performance-Friendly JS Patterns

```js
// Use passive event listeners for scroll
window.addEventListener('scroll', handler, { passive: true });

// Debounce resize events
function debounce(fn, delay = 250) {
    let timer;
    return (...args) => {
        clearTimeout(timer);
        timer = setTimeout(() => fn(...args), delay);
    };
}
window.addEventListener('resize', debounce(() => {
    // Handle resize
}));

// Use requestAnimationFrame for visual updates
function smoothUpdate() {
    requestAnimationFrame(() => {
        // DOM updates here
    });
}

// Intersection Observer instead of scroll position checking
// (already used for scroll reveal and counters)
```

---

## 5. Resource Hints

```html
<head>
    <!-- DNS Prefetch for external resources -->
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">
    <link rel="dns-prefetch" href="https://cdn.tailwindcss.com">
    <link rel="dns-prefetch" href="https://picsum.photos">

    <!-- Preconnect for critical third-party origins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Prefetch next likely page (optional) -->
    <link rel="prefetch" href="/products.php">
</head>
```

---

## 6. Core Web Vitals Targets

| Metric | Target | How to Achieve |
|---|---|---|
| **LCP** (Largest Contentful Paint) | < 2.5s | Optimize hero image, preload fonts, inline critical CSS |
| **FID** (First Input Delay) | < 100ms | Defer non-critical JS, avoid long tasks |
| **CLS** (Cumulative Layout Shift) | < 0.1 | Set image dimensions, reserve space for dynamic content |
| **INP** (Interaction to Next Paint) | < 200ms | Avoid heavy JS on interaction, use requestAnimationFrame |

---

## 7. Caching Headers (.htaccess)

```apache
# Browser caching
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpeg "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType image/webp "access plus 1 year"
    ExpiresByType image/svg+xml "access plus 1 year"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
    ExpiresByType application/x-font-woff2 "access plus 1 year"
</IfModule>

# GZIP Compression
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/css
    AddOutputFilterByType DEFLATE application/javascript application/json
    AddOutputFilterByType DEFLATE image/svg+xml
</IfModule>
```

---

## 8. Performance Checklist (Pre-delivery)

- [ ] All below-fold images have `loading="lazy"`
- [ ] All images have `width` and `height` attributes
- [ ] Hero image has `fetchpriority="high"`
- [ ] Google Fonts preconnect is present
- [ ] Font-display: swap is active
- [ ] Only necessary font weights are loaded
- [ ] JS uses `{ passive: true }` on scroll listeners
- [ ] No jQuery or heavy external JS libs
- [ ] Scroll/resize handlers are debounced or use rAF
- [ ] IntersectionObserver used instead of scroll position checks
- [ ] CSS animations use transform/opacity only
