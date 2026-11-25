# Design System Reference

Tài liệu tham khảo cho CSS, JavaScript patterns, dark mode, và animation library. AI đọc file này khi build mọi theme.

---

## 1. Base Page Template

Mọi page đều phải dùng template này:

```php
<?php include 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="vi" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="[Descriptive Vietnamese description]">

    <!-- SEO: Open Graph -->
    <meta property="og:title" content="[Page Title]">
    <meta property="og:description" content="[Page description]">
    <meta property="og:image" content="[Image URL]">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="vi_VN">

    <!-- SEO: Canonical -->
    <link rel="canonical" href="<?= SITE_URL . $_SERVER['REQUEST_URI'] ?>">

    <title>[Page Title] | <?= SITE_NAME ?></title>

    <!-- Fonts: Preload critical -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- TailwindCSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        darkMode: 'class',
        theme: {
          extend: {
            colors: {
              primary: { DEFAULT: 'THEME_PRIMARY', dark: 'THEME_PRIMARY_DARK', light: 'THEME_PRIMARY_LIGHT' },
              accent: 'THEME_ACCENT',
              surface: { DEFAULT: 'THEME_SURFACE', alt: 'THEME_SURFACE_ALT' },
            },
            fontFamily: {
              sans: ['Be Vietnam Pro', 'sans-serif'],
              serif: ['Playfair Display', 'serif'],
              mono: ['Space Grotesk', 'sans-serif'],
            }
          }
        }
      }
    </script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/custom.css">

    <!-- Schema.org Structured Data (xem seo-structured-data.md) -->
    <script type="application/ld+json">
    <?= json_encode($schema_data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
    </script>
</head>
<body class="font-sans antialiased bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 transition-colors duration-300">

<!-- Skip to content (Accessibility) -->
<a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:bg-primary focus:text-white focus:px-4 focus:py-2 focus:rounded-lg">
    Chuyển đến nội dung chính
</a>

<?php include 'includes/header.php'; ?>

<main id="main-content" role="main">
  <!-- PAGE CONTENT HERE -->
</main>

<?php include 'includes/footer.php'; ?>

<!-- Core JS -->
<script src="assets/js/main.js"></script>
<!-- Page-specific JS -->
<script>
  // Page-specific vanilla JS here
</script>
</body>
</html>
```

---

## 2. Custom CSS (assets/css/custom.css)

### 2.1 Base Reset & Utilities

```css
/* ===== BASE ===== */
:root {
    --color-primary: THEME_PRIMARY;
    --color-primary-dark: THEME_PRIMARY_DARK;
    --color-primary-light: THEME_PRIMARY_LIGHT;
    --color-accent: THEME_ACCENT;
    --color-bg: #ffffff;
    --color-surface: #f8fafc;
    --color-text: #1e293b;
    --color-text-muted: #64748b;
    --color-border: #e2e8f0;
    --transition-base: 0.25s ease;
    --transition-slow: 0.4s ease;
    --radius-sm: 0.375rem;
    --radius-md: 0.5rem;
    --radius-lg: 0.75rem;
    --radius-xl: 1rem;
    --radius-2xl: 1.5rem;
    --radius-full: 9999px;
}

html { scroll-behavior: smooth; }
*, *::before, *::after { box-sizing: border-box; }

/* Custom scrollbar */
::-webkit-scrollbar { width: 6px; }
::-webkit-scrollbar-track { background: var(--color-surface); }
::-webkit-scrollbar-thumb { background: var(--color-primary); border-radius: 3px; }
::-webkit-scrollbar-thumb:hover { background: var(--color-primary-dark); }
```

### 2.2 Dark Mode System

```css
/* ===== DARK MODE ===== */
[data-theme="dark"],
.dark {
    --color-bg: #0f172a;
    --color-surface: #1e293b;
    --color-text: #f1f5f9;
    --color-text-muted: #94a3b8;
    --color-border: #334155;
}

/* Dark mode scrollbar */
.dark ::-webkit-scrollbar-track { background: #1e293b; }
.dark ::-webkit-scrollbar-thumb { background: #475569; }

/* Dark mode images — slight brightness reduction */
.dark img:not(.no-dark-filter) {
    filter: brightness(0.9);
}

/* Dark mode toggle button */
.dark-mode-toggle {
    position: relative;
    width: 52px;
    height: 28px;
    border-radius: var(--radius-full);
    background: #e2e8f0;
    border: none;
    cursor: pointer;
    transition: background var(--transition-base);
    padding: 0;
}
.dark .dark-mode-toggle { background: #475569; }

.dark-mode-toggle::after {
    content: '';
    position: absolute;
    top: 3px; left: 3px;
    width: 22px; height: 22px;
    border-radius: 50%;
    background: white;
    transition: transform var(--transition-base);
    box-shadow: 0 1px 3px rgba(0,0,0,0.2);
}
.dark .dark-mode-toggle::after { transform: translateX(24px); }

.dark-mode-toggle .icon-sun,
.dark .dark-mode-toggle .icon-moon { display: none; }
.dark .dark-mode-toggle .icon-sun,
.dark-mode-toggle .icon-moon { display: none; }
.dark .dark-mode-toggle .icon-sun { display: inline; }
.dark-mode-toggle .icon-sun { display: inline; }
```

### 2.3 Header & Navigation

```css
/* ===== STICKY HEADER ===== */
.site-header {
    position: sticky; top: 0; z-index: 50;
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    background: rgba(255,255,255,0.92);
    border-bottom: 1px solid rgba(0,0,0,0.07);
    transition: box-shadow 0.3s, background 0.3s;
}
.dark .site-header {
    background: rgba(15,23,42,0.92);
    border-bottom: 1px solid rgba(255,255,255,0.07);
}
.site-header.scrolled { box-shadow: 0 4px 24px rgba(0,0,0,0.10); }
.dark .site-header.scrolled { box-shadow: 0 4px 24px rgba(0,0,0,0.30); }

/* Mobile menu */
.mobile-menu {
    transform: translateX(-100%);
    transition: transform 0.3s ease;
}
.mobile-menu.open { transform: translateX(0); }

/* Overlay */
.overlay {
    opacity: 0; pointer-events: none;
    transition: opacity 0.3s;
}
.overlay.active { opacity: 1; pointer-events: all; }

/* Active nav link */
.nav-link { position: relative; }
.nav-link::after {
    content: '';
    position: absolute; bottom: -4px; left: 0;
    width: 0; height: 2px;
    background: var(--color-primary);
    transition: width var(--transition-base);
}
.nav-link:hover::after,
.nav-link.active::after { width: 100%; }
```

### 2.4 Cards & Interactive Elements

```css
/* ===== CARDS ===== */
.card-hover {
    transition: transform var(--transition-base), box-shadow var(--transition-base);
}
.card-hover:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.12);
}
.dark .card-hover:hover {
    box-shadow: 0 20px 40px rgba(0,0,0,0.30);
}

/* Glassmorphism card */
.glass-card {
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.12);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
}

/* Image zoom on hover */
.img-zoom { overflow: hidden; }
.img-zoom img { transition: transform var(--transition-slow); }
.img-zoom:hover img { transform: scale(1.07); }

/* ===== BUTTONS ===== */
.btn-primary {
    display: inline-flex; align-items: center; gap: 0.5rem;
    padding: 0.75rem 1.75rem;
    border-radius: var(--radius-full);
    font-weight: 600; color: white; cursor: pointer;
    background: var(--color-primary);
    transition: all var(--transition-base);
    border: none;
}
.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    background: var(--color-primary-dark);
}
.btn-primary:focus-visible {
    outline: 3px solid var(--color-primary-light);
    outline-offset: 2px;
}

.btn-secondary {
    display: inline-flex; align-items: center; gap: 0.5rem;
    padding: 0.75rem 1.75rem;
    border-radius: var(--radius-full);
    font-weight: 600; cursor: pointer;
    background: transparent;
    border: 2px solid var(--color-primary);
    color: var(--color-primary);
    transition: all var(--transition-base);
}
.btn-secondary:hover {
    background: var(--color-primary);
    color: white;
    transform: translateY(-2px);
}

/* ===== BADGES ===== */
.badge-hot { animation: badge-pulse 2s infinite; }
@keyframes badge-pulse { 0%,100% { opacity:1; } 50% { opacity:0.75; } }
```

### 2.5 Form Elements

```css
/* ===== FORMS ===== */
.form-input {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 1.5px solid var(--color-border);
    border-radius: var(--radius-lg);
    background: var(--color-bg);
    color: var(--color-text);
    font-size: 0.95rem;
    transition: border-color var(--transition-base), box-shadow var(--transition-base);
}
.form-input:focus {
    outline: none;
    border-color: var(--color-primary);
    box-shadow: 0 0 0 3px var(--color-primary-light);
}
.dark .form-input {
    background: var(--color-surface);
    border-color: var(--color-border);
}
.form-input::placeholder { color: var(--color-text-muted); }

.form-label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
    color: var(--color-text);
}

.form-error {
    color: #ef4444;
    font-size: 0.85rem;
    margin-top: 0.25rem;
}

/* Required field indicator */
.form-label.required::after {
    content: ' *';
    color: #ef4444;
}
```

---

## 3. Animation Library

### 3.1 Scroll Reveal

```css
.reveal {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.6s ease, transform 0.6s ease;
}
.reveal.visible { opacity: 1; transform: translateY(0); }

/* Variants */
.reveal-left { opacity:0; transform:translateX(-30px); transition:opacity 0.6s ease, transform 0.6s ease; }
.reveal-left.visible { opacity:1; transform:translateX(0); }

.reveal-right { opacity:0; transform:translateX(30px); transition:opacity 0.6s ease, transform 0.6s ease; }
.reveal-right.visible { opacity:1; transform:translateX(0); }

.reveal-scale { opacity:0; transform:scale(0.9); transition:opacity 0.6s ease, transform 0.6s ease; }
.reveal-scale.visible { opacity:1; transform:scale(1); }
```

### 3.2 Stagger Animation (grid items appear 1-by-1)

```css
.stagger-container > * {
    opacity: 0;
    transform: translateY(20px);
    transition: opacity 0.5s ease, transform 0.5s ease;
}
.stagger-container.visible > *:nth-child(1) { transition-delay: 0.05s; }
.stagger-container.visible > *:nth-child(2) { transition-delay: 0.10s; }
.stagger-container.visible > *:nth-child(3) { transition-delay: 0.15s; }
.stagger-container.visible > *:nth-child(4) { transition-delay: 0.20s; }
.stagger-container.visible > *:nth-child(5) { transition-delay: 0.25s; }
.stagger-container.visible > *:nth-child(6) { transition-delay: 0.30s; }
.stagger-container.visible > *:nth-child(7) { transition-delay: 0.35s; }
.stagger-container.visible > *:nth-child(8) { transition-delay: 0.40s; }
.stagger-container.visible > *:nth-child(n+9) { transition-delay: 0.45s; }
.stagger-container.visible > * { opacity: 1; transform: translateY(0); }
```

### 3.3 Counter Animation

```css
.counter-value {
    font-variant-numeric: tabular-nums;
    /* Animated via JS — see section 4 */
}
```

### 3.4 Typing Animation

```css
.typing-text {
    border-right: 3px solid var(--color-primary);
    animation: blink-caret 0.75s step-end infinite;
    white-space: nowrap;
    overflow: hidden;
}
@keyframes blink-caret { 0%,100% { border-color: var(--color-primary); } 50% { border-color: transparent; } }
```

### 3.5 Parallax

```css
.parallax-section {
    position: relative;
    overflow: hidden;
}
.parallax-bg {
    position: absolute; top: -20%; left: 0;
    width: 100%; height: 140%;
    object-fit: cover;
    will-change: transform;
    /* Transform set via JS */
}
```

### 3.6 Skeleton Loading

```css
.skeleton {
    background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
    background-size: 200% 100%;
    animation: skeleton-load 1.5s infinite;
    border-radius: var(--radius-md);
}
.dark .skeleton {
    background: linear-gradient(90deg, #1e293b 25%, #334155 50%, #1e293b 75%);
    background-size: 200% 100%;
}
@keyframes skeleton-load { 0% { background-position:200% 0; } 100% { background-position:-200% 0; } }
```

### 3.7 Progress Bar Animation

```css
.progress-bar {
    height: 8px;
    border-radius: var(--radius-full);
    background: var(--color-surface);
    overflow: hidden;
}
.progress-fill {
    height: 100%;
    border-radius: var(--radius-full);
    background: linear-gradient(90deg, var(--color-primary), var(--color-accent));
    width: 0;
    transition: width 1.2s ease-out;
}
```

### 3.8 Reading Progress Bar (Blog)

```css
.reading-progress {
    position: fixed; top: 0; left: 0;
    height: 3px; z-index: 100;
    background: var(--color-primary);
    width: 0%;
    transition: width 0.1s linear;
}
```

### 3.9 Marquee (Client Logos)

```css
.marquee-container {
    overflow: hidden;
    white-space: nowrap;
}
.marquee-track {
    display: inline-flex;
    animation: marquee 30s linear infinite;
}
.marquee-track:hover { animation-play-state: paused; }
@keyframes marquee {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}
```

### 3.10 Page Transition

```css
.page-transition {
    animation: page-fade-in 0.4s ease-out;
}
@keyframes page-fade-in {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
```

### 3.11 Floating Elements

```css
.float-animation {
    animation: float 6s ease-in-out infinite;
}
@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}
```

### 3.12 Gradient Text

```css
.gradient-text {
    background: linear-gradient(135deg, var(--color-primary), var(--color-accent));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
```

---

## 4. JavaScript Patterns (assets/js/main.js)

```js
// ===== 1. DARK MODE TOGGLE =====
const darkModeToggle = () => {
    const toggle = document.getElementById('dark-mode-toggle');
    if (!toggle) return;

    // Check saved preference or system preference
    const savedTheme = localStorage.getItem('theme');
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

    if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
        document.documentElement.classList.add('dark');
    }

    toggle.addEventListener('click', () => {
        document.documentElement.classList.toggle('dark');
        const isDark = document.documentElement.classList.contains('dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
    });

    // Listen for system theme changes
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
        if (!localStorage.getItem('theme')) {
            document.documentElement.classList.toggle('dark', e.matches);
        }
    });
};

// ===== 2. STICKY HEADER SHADOW =====
const stickyHeader = () => {
    const header = document.querySelector('.site-header');
    if (!header) return;
    window.addEventListener('scroll', () => {
        header.classList.toggle('scrolled', window.scrollY > 10);
    }, { passive: true });
};

// ===== 3. MOBILE MENU =====
const mobileMenu = () => {
    const toggle = document.getElementById('menu-toggle');
    const menu = document.querySelector('.mobile-menu');
    const overlay = document.querySelector('.overlay');
    if (!toggle || !menu) return;

    const close = () => {
        menu.classList.remove('open');
        overlay?.classList.remove('active');
        document.body.style.overflow = '';
        toggle.setAttribute('aria-expanded', 'false');
    };

    toggle.addEventListener('click', () => {
        const isOpen = menu.classList.toggle('open');
        overlay?.classList.toggle('active');
        document.body.style.overflow = isOpen ? 'hidden' : '';
        toggle.setAttribute('aria-expanded', String(isOpen));
    });

    overlay?.addEventListener('click', close);

    // Close on Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && menu.classList.contains('open')) close();
    });
};

// ===== 4. SCROLL REVEAL =====
const scrollReveal = () => {
    const revealElements = document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale, .stagger-container');
    if (!revealElements.length) return;

    const observer = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                e.target.classList.add('visible');
                observer.unobserve(e.target); // Only animate once
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

    revealElements.forEach(el => observer.observe(el));
};

// ===== 5. COUNTER ANIMATION =====
const counterAnimation = () => {
    const counters = document.querySelectorAll('[data-counter]');
    if (!counters.length) return;

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const el = entry.target;
                const target = parseInt(el.dataset.counter, 10);
                const duration = parseInt(el.dataset.duration || '2000', 10);
                const suffix = el.dataset.suffix || '';
                const prefix = el.dataset.prefix || '';
                let start = 0;
                const startTime = performance.now();

                const animate = (now) => {
                    const progress = Math.min((now - startTime) / duration, 1);
                    const eased = 1 - Math.pow(1 - progress, 3); // easeOutCubic
                    const current = Math.round(eased * target);
                    el.textContent = prefix + current.toLocaleString('vi-VN') + suffix;
                    if (progress < 1) requestAnimationFrame(animate);
                };
                requestAnimationFrame(animate);
                observer.unobserve(el);
            }
        });
    }, { threshold: 0.3 });

    counters.forEach(el => observer.observe(el));
};

// ===== 6. TYPING ANIMATION =====
const typingAnimation = () => {
    const el = document.querySelector('[data-typing]');
    if (!el) return;

    const texts = JSON.parse(el.dataset.typing);
    let textIndex = 0, charIndex = 0, isDeleting = false;

    const type = () => {
        const currentText = texts[textIndex];

        if (isDeleting) {
            el.textContent = currentText.substring(0, charIndex--);
        } else {
            el.textContent = currentText.substring(0, charIndex++);
        }

        let speed = isDeleting ? 40 : 80;

        if (!isDeleting && charIndex === currentText.length + 1) {
            speed = 2000; // Pause at end
            isDeleting = true;
        } else if (isDeleting && charIndex < 0) {
            isDeleting = false;
            textIndex = (textIndex + 1) % texts.length;
            speed = 500;
        }
        setTimeout(type, speed);
    };
    type();
};

// ===== 7. PARALLAX =====
const parallaxEffect = () => {
    const parallaxBgs = document.querySelectorAll('.parallax-bg');
    if (!parallaxBgs.length) return;

    window.addEventListener('scroll', () => {
        parallaxBgs.forEach(bg => {
            const section = bg.parentElement;
            const rect = section.getBoundingClientRect();
            const speed = parseFloat(bg.dataset.speed || '0.5');
            if (rect.bottom > 0 && rect.top < window.innerHeight) {
                const yPos = -(rect.top * speed);
                bg.style.transform = `translateY(${yPos}px)`;
            }
        });
    }, { passive: true });
};

// ===== 8. SMOOTH SCROLL NAV =====
const smoothScrollNav = () => {
    document.querySelectorAll('a[href^="#"]').forEach(link => {
        link.addEventListener('click', e => {
            const target = document.querySelector(link.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
};

// ===== 9. READING PROGRESS (Blog) =====
const readingProgress = () => {
    const bar = document.querySelector('.reading-progress');
    const article = document.querySelector('article');
    if (!bar || !article) return;

    window.addEventListener('scroll', () => {
        const rect = article.getBoundingClientRect();
        const progress = Math.max(0, Math.min(1,
            -rect.top / (rect.height - window.innerHeight)
        ));
        bar.style.width = (progress * 100) + '%';
    }, { passive: true });
};

// ===== 10. PROGRESS BARS =====
const progressBars = () => {
    const bars = document.querySelectorAll('.progress-fill[data-width]');
    if (!bars.length) return;

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.width = entry.target.dataset.width + '%';
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.3 });

    bars.forEach(bar => observer.observe(bar));
};

// ===== 11. BACK TO TOP =====
const backToTop = () => {
    const btn = document.getElementById('back-to-top');
    if (!btn) return;

    window.addEventListener('scroll', () => {
        btn.classList.toggle('opacity-0', window.scrollY < 300);
        btn.classList.toggle('pointer-events-none', window.scrollY < 300);
    }, { passive: true });

    btn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
};

// ===== 12. FOCUS TRAP (Modal/Mobile Menu) =====
const focusTrap = (container) => {
    const focusable = container.querySelectorAll(
        'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
    );
    const first = focusable[0];
    const last = focusable[focusable.length - 1];

    container.addEventListener('keydown', (e) => {
        if (e.key !== 'Tab') return;
        if (e.shiftKey) {
            if (document.activeElement === first) { e.preventDefault(); last.focus(); }
        } else {
            if (document.activeElement === last) { e.preventDefault(); first.focus(); }
        }
    });
};

// ===== INIT ALL =====
document.addEventListener('DOMContentLoaded', () => {
    darkModeToggle();
    stickyHeader();
    mobileMenu();
    scrollReveal();
    counterAnimation();
    smoothScrollNav();
    progressBars();
    backToTop();

    // Page transition
    document.body.classList.add('page-transition');
});
```

---

## 5. Project Structure (Updated)

```
{site-name}/
├── index.php
├── [theme-pages].php
├── includes/
│   ├── config.php          <- Constants, data, helpers, i18n, schema
│   ├── functions.php       <- format_price(), render_stars(), etc.
│   ├── header.php          <- Sticky header + nav + dark toggle + lang switch
│   ├── footer.php          <- Footer + back-to-top + schema
│   └── components/         <- Reusable PHP components
│       ├── card-product.php
│       ├── card-service.php
│       ├── card-course.php
│       ├── hero-section.php
│       ├── testimonial-slider.php
│       ├── contact-form.php
│       ├── stats-counter.php
│       └── breadcrumbs.php
├── assets/
│   ├── css/
│   │   └── custom.css
│   └── js/
│       └── main.js
├── .htaccess               <- Security, caching, rewrite rules
├── 404.php                 <- Custom error page
└── 500.php                 <- Server error page
```
