# Accessibility (A11y) Reference

Tài liệu tham khảo cho WCAG 2.1 Level AA compliance. Mọi website phải tuân thủ các quy tắc trong file này.

---

## 1. Nguyên tắc chung

### MUST DO — Bắt buộc
- **Skip-to-content link**: Link ẩn đầu tiên trong body, hiện khi focus
- **Semantic HTML**: Dùng đúng element (header, nav, main, section, article, aside, footer)
- **Single h1**: Mỗi page chỉ 1 thẻ `<h1>`, heading hierarchy đúng thứ tự (h1→h2→h3)
- **Alt text**: Mọi `<img>` phải có alt text mô tả bằng tiếng Việt. Decorative images dùng `alt=""`
- **Color contrast**: Text/background ratio tối thiểu 4.5:1 (normal text), 3:1 (large text ≥18px bold)
- **Focus visible**: Mọi interactive element phải có `:focus-visible` style rõ ràng
- **Keyboard navigation**: Tất cả chức năng phải dùng được bằng keyboard
- **Language**: `<html lang="vi">`

---

## 2. ARIA Patterns

### 2.1 Navigation

```html
<!-- Main navigation -->
<nav aria-label="Điều hướng chính" role="navigation">
    <ul role="menubar">
        <li role="none">
            <a role="menuitem" href="/" aria-current="page">Trang chủ</a>
        </li>
        <li role="none">
            <a role="menuitem" href="/about.php">Giới thiệu</a>
        </li>
        <!-- Dropdown -->
        <li role="none">
            <button role="menuitem" aria-haspopup="true" aria-expanded="false" id="services-btn">
                Dịch vụ
                <svg aria-hidden="true"><!-- chevron icon --></svg>
            </button>
            <ul role="menu" aria-labelledby="services-btn" hidden>
                <li role="none"><a role="menuitem" href="/service-1.php">Dịch vụ 1</a></li>
                <li role="none"><a role="menuitem" href="/service-2.php">Dịch vụ 2</a></li>
            </ul>
        </li>
    </ul>
</nav>

<!-- Footer navigation -->
<nav aria-label="Liên kết footer">
    <!-- ... -->
</nav>
```

### 2.2 Mobile Menu

```html
<!-- Hamburger button -->
<button
    id="menu-toggle"
    aria-label="Mở menu điều hướng"
    aria-expanded="false"
    aria-controls="mobile-menu"
    class="lg:hidden"
>
    <span class="sr-only">Menu</span>
    <svg aria-hidden="true"><!-- hamburger icon --></svg>
</button>

<!-- Mobile menu panel -->
<div
    id="mobile-menu"
    class="mobile-menu"
    role="dialog"
    aria-modal="true"
    aria-label="Menu điều hướng"
>
    <button aria-label="Đóng menu" class="close-menu">
        <svg aria-hidden="true"><!-- close icon --></svg>
    </button>
    <nav aria-label="Menu di động">
        <ul>
            <li><a href="/">Trang chủ</a></li>
            <!-- ... -->
        </ul>
    </nav>
</div>

<!-- Overlay -->
<div class="overlay" aria-hidden="true"></div>
```

### 2.3 Modal / Lightbox

```html
<div
    id="image-modal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="modal-title"
    aria-describedby="modal-desc"
    hidden
>
    <h2 id="modal-title" class="sr-only">Xem ảnh chi tiết</h2>
    <p id="modal-desc" class="sr-only">Nhấn Escape hoặc nút đóng để thoát</p>

    <button aria-label="Đóng" class="modal-close">
        <svg aria-hidden="true"><!-- close icon --></svg>
    </button>

    <button aria-label="Ảnh trước" class="modal-prev">
        <svg aria-hidden="true"><!-- prev icon --></svg>
    </button>

    <img src="" alt="[Vietnamese description]" id="modal-image">

    <button aria-label="Ảnh tiếp theo" class="modal-next">
        <svg aria-hidden="true"><!-- next icon --></svg>
    </button>
</div>
```

### 2.4 Tabs (Menu categories, Course curriculum)

```html
<div role="tablist" aria-label="Danh mục menu">
    <button role="tab" aria-selected="true" aria-controls="tab-khaivi" id="tab-btn-khaivi">
        Khai vị
    </button>
    <button role="tab" aria-selected="false" aria-controls="tab-monchinh" id="tab-btn-monchinh" tabindex="-1">
        Món chính
    </button>
    <button role="tab" aria-selected="false" aria-controls="tab-trangmieng" id="tab-btn-trangmieng" tabindex="-1">
        Tráng miệng
    </button>
</div>

<div role="tabpanel" id="tab-khaivi" aria-labelledby="tab-btn-khaivi">
    <!-- Content -->
</div>
<div role="tabpanel" id="tab-monchinh" aria-labelledby="tab-btn-monchinh" hidden>
    <!-- Content -->
</div>
<div role="tabpanel" id="tab-trangmieng" aria-labelledby="tab-btn-trangmieng" hidden>
    <!-- Content -->
</div>
```

**Keyboard behavior**: Arrow keys to switch tabs, Tab to enter panel.

### 2.5 Accordion (FAQ, Curriculum)

```html
<div class="accordion">
    <h3>
        <button
            aria-expanded="false"
            aria-controls="accordion-1"
            class="accordion-trigger"
        >
            <span>Chương 1: Giới thiệu</span>
            <svg aria-hidden="true" class="accordion-icon"><!-- chevron --></svg>
        </button>
    </h3>
    <div id="accordion-1" role="region" aria-labelledby="accordion-trigger-1" hidden>
        <div class="accordion-content">
            <!-- Content -->
        </div>
    </div>
</div>
```

### 2.6 Search Form

```html
<form role="search" aria-label="Tìm kiếm sản phẩm">
    <label for="search-input" class="sr-only">Nhập từ khóa tìm kiếm</label>
    <input
        type="search"
        id="search-input"
        name="q"
        placeholder="Tìm kiếm..."
        autocomplete="off"
        aria-describedby="search-hint"
    >
    <span id="search-hint" class="sr-only">Nhập tên sản phẩm, danh mục hoặc từ khóa</span>
    <button type="submit" aria-label="Tìm kiếm">
        <svg aria-hidden="true"><!-- search icon --></svg>
    </button>
</form>
```

### 2.7 Product / Listing Cards

```html
<article class="card-hover" aria-label="Tai nghe Bluetooth Pro Max - 1.290.000đ">
    <a href="product-detail.php?id=1" class="block" aria-label="Xem chi tiết Tai nghe Bluetooth Pro Max">
        <div class="img-zoom">
            <img
                src="image.jpg"
                alt="Tai nghe Bluetooth Pro Max màu đen, kiểu dáng over-ear"
                loading="lazy"
                width="400"
                height="300"
            >
        </div>
    </a>
    <div class="p-4">
        <span class="badge" aria-label="Giảm giá 25%">-25%</span>
        <h3><a href="product-detail.php?id=1">Tai nghe Bluetooth Pro Max</a></h3>
        <div aria-label="Đánh giá 4.5 trên 5 sao" role="img">
            <!-- Stars rendered visually -->
            <span class="sr-only">Đánh giá: 4.5/5 sao (128 đánh giá)</span>
        </div>
        <p class="price">
            <span aria-label="Giá hiện tại">1.290.000đ</span>
            <del aria-label="Giá gốc">1.720.000đ</del>
        </p>
        <button class="btn-primary" aria-label="Thêm Tai nghe Bluetooth Pro Max vào giỏ hàng">
            Thêm vào giỏ
        </button>
    </div>
</article>
```

### 2.8 Star Rating Display

```html
<!-- Read-only rating display -->
<div role="img" aria-label="Đánh giá 4.5 trên 5 sao">
    <?php for ($i = 1; $i <= 5; $i++): ?>
        <svg aria-hidden="true" class="<?= $i <= $rating ? 'text-yellow-400' : 'text-gray-300' ?>">
            <!-- star icon -->
        </svg>
    <?php endfor; ?>
    <span class="sr-only"><?= $rating ?>/5 sao</span>
</div>
```

### 2.9 Testimonial Slider

```html
<section aria-label="Nhận xét từ khách hàng" aria-roledescription="carousel">
    <h2>Khách hàng nói gì</h2>
    <div aria-live="polite">
        <div role="group" aria-roledescription="slide" aria-label="Nhận xét 1 trên 3">
            <blockquote>
                <p>"Dịch vụ tuyệt vời, rất hài lòng!"</p>
                <footer>
                    <cite>— Nguyễn Thị Hoa</cite>
                </footer>
            </blockquote>
        </div>
    </div>
    <button aria-label="Nhận xét trước">←</button>
    <button aria-label="Nhận xét tiếp theo">→</button>
</section>
```

---

## 3. Keyboard Navigation Patterns

### Focus Management Rules
```
Tab          → Move to next focusable element
Shift+Tab    → Move to previous focusable element
Enter/Space  → Activate button/link
Escape       → Close modal/menu/dropdown
Arrow Keys   → Navigate within tabs, menus, sliders
Home/End     → Jump to first/last item in list
```

### Focus Styles (CSS)

```css
/* Remove default outline, add custom focus */
*:focus { outline: none; }

*:focus-visible {
    outline: 3px solid var(--color-primary);
    outline-offset: 2px;
    border-radius: 2px;
}

/* Dark mode focus */
.dark *:focus-visible {
    outline-color: var(--color-primary-light);
}

/* Skip-to-content */
.skip-to-content {
    position: absolute;
    top: -100%;
    left: 16px;
    background: var(--color-primary);
    color: white;
    padding: 8px 16px;
    border-radius: 0 0 8px 8px;
    z-index: 100;
    transition: top 0.2s;
}
.skip-to-content:focus {
    top: 0;
}
```

### Focus Trap JS

```js
// Focus trap for modals and mobile menu
function createFocusTrap(container) {
    const focusableSelectors = [
        'a[href]', 'button:not([disabled])', 'input:not([disabled])',
        'select:not([disabled])', 'textarea:not([disabled])',
        '[tabindex]:not([tabindex="-1"])'
    ].join(', ');

    const focusableElements = container.querySelectorAll(focusableSelectors);
    const firstFocusable = focusableElements[0];
    const lastFocusable = focusableElements[focusableElements.length - 1];

    // Focus first element when trap activates
    firstFocusable?.focus();

    const handleKeydown = (e) => {
        if (e.key !== 'Tab') return;

        if (e.shiftKey) {
            if (document.activeElement === firstFocusable) {
                e.preventDefault();
                lastFocusable.focus();
            }
        } else {
            if (document.activeElement === lastFocusable) {
                e.preventDefault();
                firstFocusable.focus();
            }
        }
    };

    container.addEventListener('keydown', handleKeydown);

    return () => container.removeEventListener('keydown', handleKeydown);
}
```

---

## 4. Color Contrast Quick Reference

| Element | Min Ratio | Example |
|---|---|---|
| Body text (< 18px) | 4.5:1 | #374151 on #ffffff ✅ (9.7:1) |
| Large text (≥ 18px bold / 24px) | 3:1 | #64748b on #ffffff ✅ (4.6:1) |
| UI components (buttons, inputs) | 3:1 | Border, icon colors |
| Placeholder text | 4.5:1 | #9ca3af on #ffffff ❌ (2.9:1) → use #6b7280 ✅ |

### Dark mode safe combinations
| Text Color | Background | Ratio |
|---|---|---|
| #f1f5f9 | #0f172a | 15.4:1 ✅ |
| #94a3b8 | #0f172a | 5.5:1 ✅ |
| #64748b | #0f172a | 3.6:1 ✅ (large text only) |
| #475569 | #0f172a | 2.3:1 ❌ |

---

## 5. Form Accessibility

```html
<form aria-label="Form liên hệ" novalidate>
    <!-- Text input with label -->
    <div class="form-group">
        <label for="fullname" class="form-label required">
            Họ và tên
        </label>
        <input
            type="text"
            id="fullname"
            name="fullname"
            class="form-input"
            required
            aria-required="true"
            aria-describedby="fullname-error"
            autocomplete="name"
            placeholder="Nguyễn Văn An"
        >
        <p id="fullname-error" class="form-error" role="alert" hidden>
            Vui lòng nhập họ và tên
        </p>
    </div>

    <!-- Email -->
    <div class="form-group">
        <label for="email" class="form-label required">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            class="form-input"
            required
            aria-required="true"
            aria-describedby="email-error"
            autocomplete="email"
            placeholder="email@example.com"
        >
        <p id="email-error" class="form-error" role="alert" hidden>
            Vui lòng nhập email hợp lệ
        </p>
    </div>

    <!-- Phone -->
    <div class="form-group">
        <label for="phone" class="form-label">Số điện thoại</label>
        <input
            type="tel"
            id="phone"
            name="phone"
            class="form-input"
            autocomplete="tel"
            placeholder="0912 345 678"
            pattern="[0-9]{10,11}"
            aria-describedby="phone-hint"
        >
        <p id="phone-hint" class="text-sm text-gray-500">Nhập 10-11 số</p>
    </div>

    <!-- Select -->
    <div class="form-group">
        <label for="subject" class="form-label required">Chủ đề</label>
        <select id="subject" name="subject" class="form-input" required aria-required="true">
            <option value="" disabled selected>-- Chọn chủ đề --</option>
            <option value="tuvan">Tư vấn</option>
            <option value="baogia">Báo giá</option>
            <option value="hotro">Hỗ trợ</option>
            <option value="khac">Khác</option>
        </select>
    </div>

    <!-- Textarea -->
    <div class="form-group">
        <label for="message" class="form-label required">Nội dung</label>
        <textarea
            id="message"
            name="message"
            class="form-input"
            rows="5"
            required
            aria-required="true"
            placeholder="Nhập nội dung tin nhắn của bạn..."
        ></textarea>
    </div>

    <!-- Submit -->
    <button type="submit" class="btn-primary">
        Gửi tin nhắn
    </button>

    <!-- Form-level error summary -->
    <div id="form-errors" role="alert" aria-live="assertive" class="hidden">
        <p class="font-semibold text-red-600">Vui lòng sửa các lỗi sau:</p>
        <ul id="error-list"></ul>
    </div>
</form>
```

### Form Validation JS

```js
function validateForm(form) {
    const errors = [];
    const requiredFields = form.querySelectorAll('[required]');

    requiredFields.forEach(field => {
        const errorEl = document.getElementById(field.id + '-error');

        if (!field.value.trim()) {
            errors.push({ field, message: `Vui lòng nhập ${field.previousElementSibling.textContent}` });
            field.classList.add('border-red-500');
            field.setAttribute('aria-invalid', 'true');
            if (errorEl) { errorEl.textContent = errors[errors.length - 1].message; errorEl.hidden = false; }
        } else {
            field.classList.remove('border-red-500');
            field.removeAttribute('aria-invalid');
            if (errorEl) errorEl.hidden = true;
        }
    });

    // Show error summary
    if (errors.length > 0) {
        const errorSummary = document.getElementById('form-errors');
        const errorList = document.getElementById('error-list');
        errorList.innerHTML = errors.map(e => `<li>${e.message}</li>`).join('');
        errorSummary.classList.remove('hidden');
        errorSummary.focus();
        errors[0].field.focus();
    }

    return errors.length === 0;
}
```

---

## 6. Screen Reader Utilities

```css
/* Visually hidden but accessible to screen readers */
.sr-only {
    position: absolute;
    width: 1px; height: 1px;
    padding: 0; margin: -1px;
    overflow: hidden;
    clip: rect(0,0,0,0);
    white-space: nowrap;
    border-width: 0;
}

/* Show on focus (for skip links) */
.sr-only:focus,
.sr-only:active,
.focus\:not-sr-only:focus {
    position: static;
    width: auto; height: auto;
    padding: inherit; margin: inherit;
    overflow: visible;
    clip: auto;
    white-space: normal;
}
```

---

## 7. Accessibility Checklist (Pre-delivery)

- [ ] Skip-to-content link hoạt động
- [ ] Mỗi page có 1 `<h1>` duy nhất, heading hierarchy đúng
- [ ] Mọi `<img>` có alt text tiếng Việt (hoặc alt="" nếu decorative)
- [ ] Mọi button/link có text hoặc aria-label rõ ràng
- [ ] Tab order logic: left→right, top→bottom
- [ ] Focus-visible rõ ràng trên mọi interactive element
- [ ] Modal/menu có focus trap + Escape to close
- [ ] Form inputs có label, required indicator, error messages
- [ ] Color contrast đạt WCAG AA (4.5:1 text, 3:1 UI)
- [ ] Keyboard navigation hoạt động cho tabs, accordion, menu, slider
- [ ] `aria-expanded`, `aria-selected`, `aria-current` cập nhật đúng
- [ ] Decorative icons dùng `aria-hidden="true"`
- [ ] Live regions (`aria-live`) cho dynamic content
