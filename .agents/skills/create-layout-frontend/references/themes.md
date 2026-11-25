# Theme Profiles

Reference document chứa chi tiết 8 theme profiles. AI đọc file này khi cần thông tin chi tiết về theme đã chọn.

---

## THEME 1 — 🛍️ WEB BÁN HÀNG / ECOMMERCE

### Auto Defaults
| Field | Value |
|---|---|
| Site Name | ShopViet |
| Tagline | Mua sắm thông minh - Giá tốt mỗi ngày |
| Primary | #1a73e8 (Tiki Blue) |
| Accent | #ff6b35 (Orange) |
| Category | Electronics & Gadgets |

### Interactive Questions
- Tên cửa hàng?
- Danh mục sản phẩm? (Điện tử / Thời trang / Mỹ phẩm / Gia dụng / Thực phẩm / Khác)
- Màu thương hiệu?
- Có danh sách sản phẩm thực tế không? (Nếu có: paste vào)

### Pages
- index.php — Hero banner, flash sale, categories, featured products
- products.php — Product listing with filter + sort sidebar
- product-detail.php — Image gallery, specs, reviews, add-to-cart
- cart.php — Cart totals, coupon, order summary
- checkout.php (optional)
- search.php (optional)

### Key Components
- Mega-menu with category dropdown
- Flash Sale section: countdown timer + horizontal scroll row
- Product card: image zoom, badge, stars, price, strikethrough, hover CTA
- 5-col product grid (desktop) / 2-col (mobile)
- Sticky cart sidebar

### Design System — Light Mode
```
Font: Be Vietnam Pro
Primary: #1a73e8 | Dark: #1557b0 | Light: #e8f0fe
Accent: #ff6b35 | Success: #00b14f | Danger: #ee4d2d
Background: #ffffff | Surface: #f8fafc | Text: #1e293b | Text-muted: #64748b
Radius: rounded-xl cards, rounded-full search/buttons
Shadow: shadow-md default, shadow-xl on hover
```

### Design System — Dark Mode
```
Background: #0f172a | Surface: #1e293b | Surface-hover: #334155
Text: #f1f5f9 | Text-muted: #94a3b8
Primary: #60a5fa | Accent: #fb923c
Border: #334155
Shadow: shadow-md with rgba(0,0,0,0.3)
```

### Data
- 12+ products: id, name, price, original_price, discount_pct, image, category, rating, stock, badge
- 8+ categories with emoji icons
- 3 hero banners with gradient overlays
- Vietnamese names + prices (99.000đ - 15.000.000đ)

---

## THEME 2 — 🏢 WEB GIỚI THIỆU CÔNG TY / CORPORATE

### Auto Defaults
| Field | Value |
|---|---|
| Company | Vina Solutions |
| Tagline | Đối tác tin cậy - Giải pháp toàn diện |
| Primary | #0f172a (Navy) + #3b82f6 (Blue) |
| Accent | #f59e0b (Gold) |
| Industry | Technology & IT Services |

### Interactive Questions
- Tên công ty?
- Lĩnh vực? (IT / Xây dựng / Tư vấn / Sản xuất / Y tế / Khác)
- Màu thương hiệu?
- Có nội dung thực tế không? (dịch vụ, đội ngũ, dự án)

### Pages
- index.php — Hero, services, stats counter, team, clients, CTA
- about.php — Story, mission, values, timeline
- services.php — Service cards with icons
- projects.php — Portfolio grid with category filter
- contact.php — Form, map embed, info

### Key Components
- Fullscreen hero with image/video background + overlay
- Animated stats counter (scroll-triggered, vanilla JS)
- Service cards: icon, title, description, CTA
- Portfolio grid: hover overlay (category filter)
- Team cards: photo, name, title, social links
- Client logos CSS marquee
- Contact form with validation

### Design System — Light Mode
```
Font: Be Vietnam Pro
Primary: #0f172a | Blue: #3b82f6 | Accent: #f59e0b
Background: #ffffff | Surface: #f8fafc (alternating sections)
Text: #1e293b | Text-muted: #64748b
Radius: rounded-lg cards, rounded-md buttons
Style: Professional, clean, corporate
```

### Design System — Dark Mode
```
Background: #020617 | Surface: #0f172a | Surface-alt: #1e293b
Text: #e2e8f0 | Text-muted: #94a3b8
Blue: #60a5fa | Accent: #fbbf24
Border: #1e293b
```

### Data
- 6 services with icons
- 8 team members: name, title, photo, bio
- 6 projects: name, category, image, client
- Stats: years, clients, projects, awards

---

## THEME 3 — 🏠 WEB BẤT ĐỘNG SẢN / REAL ESTATE

### Auto Defaults
| Field | Value |
|---|---|
| Agency | VietHome Realty |
| Tagline | Ngôi nhà mơ ước - Giá trị thật sự |
| Primary | #16a34a (Green) |
| Accent | #f97316 (Orange) |
| Type | Căn hộ & Nhà phố |

### Interactive Questions
- Tên công ty / sàn BĐS?
- Loại BĐS chủ đạo? (Căn hộ / Nhà phố / Đất nền / Biệt thự / Thương mại / Tất cả)
- Màu thương hiệu?
- Thành phố hoạt động chính?

### Pages
- index.php — Hero search, featured listings, projects, why us, CTA
- listings.php — Listing grid with filters (loại, giá, diện tích, quận)
- property-detail.php — Gallery, specs, map, booking form
- projects.php — Dự án nổi bật
- contact.php — Tư vấn form + hotline

### Key Components
- Hero with big search form (location, type, price, submit)
- Property card: photo, type badge, price, area m², beds, baths, location
- Filter sidebar: loại / giá min-max / diện tích / quận
- Image gallery lightbox (click to fullscreen)
- Booking appointment form (date picker)
- Google Maps iframe embed
- Agent profile card

### Design System — Light Mode
```
Font: Be Vietnam Pro
Primary: #16a34a | Dark: #14532d | Light: #dcfce7
Accent: #f97316 | Text: #1e293b
Background: #ffffff | Surface: #f0fdf4
Radius: rounded-2xl cards, rounded-lg buttons
Hover: shadow-2xl + scale(1.02)
```

### Design System — Dark Mode
```
Background: #052e16 | Surface: #14532d | Surface-hover: #166534
Text: #ecfdf5 | Text-muted: #86efac
Primary: #4ade80 | Accent: #fb923c
Border: #166534
```

### Data
- 12+ listings: title, type, price, area, beds, baths, address, district, image, badge
- Prices: 500 triệu - 50 tỷ (format: 2,5 tỷ or 850 triệu)
- 4 featured projects
- Real Vietnamese districts

---

## THEME 4 — 📝 WEB BLOG / MAGAZINE

### Auto Defaults
| Field | Value |
|---|---|
| Blog Name | VietInsight |
| Tagline | Góc nhìn sắc bén - Thông tin chính xác |
| Primary | #dc2626 (Red) |
| Accent | #1d4ed8 (Blue) |
| Niche | Công nghệ & Khởi nghiệp |

### Interactive Questions
- Tên blog / tạp chí?
- Chủ đề? (Công nghệ / Kinh doanh / Lifestyle / Thể thao / Ẩm thực / Khác)
- Màu chủ đạo?
- Layout: Magazine (nhiều cột) hay Minimal?

### Pages
- index.php — Featured hero post, latest posts grid, categories, sidebar
- category.php — Posts by category
- article.php — Full article, TOC, author bio, related posts, comments

### Key Components
- Featured hero: large image + overlay text
- Post card: thumbnail, category badge, title, excerpt, author, date, read time
- Magazine grid: 1 large + 4 small (CSS grid)
- Sidebar: trending, popular tags, newsletter, social follow
- Article: reading progress bar, share buttons, sticky TOC
- Author bio card

### Design System — Light Mode
```
Font: Merriweather (body) + Be Vietnam Pro (UI)
Primary: #dc2626 | Text: #111827 body #374151
Line height: 1.8 for readability
Background: #ffffff | Surface: #fafafa
Radius: rounded-lg cards
```

### Design System — Dark Mode
```
Background: #18181b | Surface: #27272a | Surface-alt: #3f3f46
Text: #fafafa | Text-muted: #a1a1aa
Primary: #f87171 | Accent: #60a5fa
Border: #3f3f46
```

### Data
- 12+ articles: title, excerpt, content, author, category, date, read_time, image, tags
- 4 categories with post counts
- 3 authors with bio and photo

---

## THEME 5 — ✈️ WEB BOOKING DU LỊCH / TRAVEL & BOOKING

### Auto Defaults
| Field | Value |
|---|---|
| Brand | VietTravel |
| Tagline | Khám phá Việt Nam - Trải nghiệm đỉnh cao |
| Primary | #0ea5e9 (Sky Blue) |
| Accent | #f59e0b (Amber) |
| Focus | Tour nội địa |

### Interactive Questions
- Tên công ty du lịch?
- Loại dịch vụ? (Tour / Khách sạn / Vé máy bay / Combo / Tất cả)
- Điểm đến chủ đạo?
- Màu thương hiệu?

### Pages
- index.php — Hero search widget, featured tours, destinations, testimonials
- tours.php — Tour list with filter (điểm đến, ngày đi, số ngày, giá)
- tour-detail.php — Itinerary tabs, gallery, booking sidebar, reviews
- destinations.php — Destination grid
- booking.php (optional)

### Key Components
- Hero with big search: destination, departure date, people
- Destination card: photo + gradient overlay, city name, tour count
- Tour card: image, duration, price/person, rating, highlights icons
- Tour detail: day-by-day accordion itinerary
- Booking sticky sidebar: price, date picker, group size
- Testimonial slider
- Featured destinations horizontal scroll

### Design System — Light Mode
```
Font: Be Vietnam Pro
Primary: #0ea5e9 | Dark: #0369a1 | Light: #e0f2fe
Accent: #f59e0b | Success: #10b981
Background: #ffffff | Surface: sky gradient hero
Radius: rounded-2xl cards, rounded-full buttons
Hover: shadow-2xl + translateY(-6px)
```

### Design System — Dark Mode
```
Background: #0c4a6e | Surface: #075985 | Surface-hover: #0369a1
Text: #e0f2fe | Text-muted: #7dd3fc
Primary: #38bdf8 | Accent: #fbbf24
Border: #0369a1
```

### Data
- 10+ tours: name, duration (days), price_per_person, rating, highlights, itinerary[], image, destination
- 8 destinations with photos
- 3 testimonials
- Prices: 990.000đ - 25.000.000đ per person

---

## THEME 6 — 🍽️ WEB NHÀ HÀNG / RESTAURANT

### Auto Defaults
| Field | Value |
|---|---|
| Restaurant | Phố Bếp |
| Tagline | Hương vị truyền thống - Không gian hiện đại |
| Primary | #b45309 (Warm Brown) |
| Accent | #ef4444 (Red) |
| Cuisine | Ẩm thực Việt Nam |

### Interactive Questions
- Tên nhà hàng?
- Phong cách ẩm thực? (Việt Nam / Âu / Nhật / Hàn / Fusion / Khác)
- Màu thương hiệu?
- Có chức năng đặt bàn online không?

### Pages
- index.php — Hero, signature dishes, story, gallery, reservation CTA
- menu.php — Menu by tabs: Khai vị / Món chính / Tráng miệng / Đồ uống
- reservation.php — Booking form (date, time, people, name, phone)
- about.php (optional)
- gallery.php (optional)

### Key Components
- Atmospheric hero with dark overlay + elegant typography
- Menu item card: photo, name, desc, price, Veg/Cay/Bestseller badge
- Sticky menu category tabs
- Reservation form with date/time validation
- Chef profile card
- Photo masonry gallery
- Opening hours widget
- Ambiance slideshow

### Design System — Light Mode
```
Font: Playfair Display (headings) + Be Vietnam Pro (body)
Primary: #b45309 | Dark: #78350f | Light: #fef3c7
Accent: #ef4444 | Gold: #d97706
Background: white | Surface: #fffbeb
Style: Elegant, warm, inviting
```

### Design System — Dark Mode
```
Background: #1c1917 | Surface: #292524 | Surface-hover: #44403c
Text: #fef3c7 | Text-muted: #d6d3d1
Primary: #f59e0b | Accent: #f87171 | Gold: #fbbf24
Border: #44403c
Style: Moody, intimate, candlelit ambiance
```

### Data
- 20+ menu items: name, category, price, description, image, badges
- 4 menu categories
- Opening hours: Mon-Sun
- Address, phone, 3 chef profiles

---

## THEME 7 — 💼 WEB PORTFOLIO / PERSONAL

### Auto Defaults
| Field | Value |
|---|---|
| Name | Nguyen Van An |
| Title | Full-stack Developer & UI Designer |
| Primary | #7c3aed (Purple) |
| Accent | #06b6d4 (Cyan) |
| Dark mode | Yes (default) |

### Interactive Questions
- Họ và tên?
- Nghề nghiệp / chuyên môn?
- Stack công nghệ / kỹ năng chính?
- Màu thương hiệu?
- Dark hay Light mode mặc định?

### Pages
- index.php — Single page: Hero, About, Skills, Projects, Experience, Contact
- project-detail.php (optional)

### Key Components
- Hero: name + title with typing animation (vanilla JS) + CTA buttons
- About: photo, bio, stats (years exp, projects, clients)
- Skills: progress bars with proficiency levels
- Projects grid: screenshot, tech badges, live/GitHub links, hover overlay
- Experience timeline
- Contact form + social links
- Floating dot navigation (single-page)

### Design System — Light Mode
```
Font: Space Grotesk (headings) + Be Vietnam Pro (body)
Primary: #7c3aed | Dark: #5b21b6 | Light: #ede9fe
Accent: #06b6d4
Background: #ffffff | Surface: #faf5ff
Radius: rounded-xl | Glassmorphism cards
```

### Design System — Dark Mode (Default)
```
Background: #0f0a1e | Surface: #1a1033 | Surface-hover: #2d1f5e
Text: #e2e8f0 | Text-muted: #a78bfa
Primary: #a78bfa | Accent: #22d3ee
Border: #2d1f5e
Glow: 0 0 30px rgba(124,58,237,0.3)
Animation: typing effect, scroll reveal, hover lift
Glassmorphism: background rgba(255,255,255,0.05), border rgba(255,255,255,0.1), backdrop-filter blur(12px)
```

### Data
- 6+ projects: name, description, tech_stack[], image, live_url, github_url
- 8+ skills with proficiency 0-100
- 3 work experiences with timeline
- Contact info and social profiles

---

## THEME 8 — 🎓 WEB GIÁO DỤC / EDUCATION & COURSE

### Auto Defaults
| Field | Value |
|---|---|
| Platform | EduViet Academy |
| Tagline | Học thực chiến - Làm được ngay |
| Primary | #7c3aed (Purple) |
| Accent | #f59e0b (Amber) |
| Focus | Lập trình & Thiết kế |

### Interactive Questions
- Tên trường / trung tâm?
- Lĩnh vực giảng dạy? (IT / Thiết kế / Ngoại ngữ / Marketing / Kỹ năng / Khác)
- Màu thương hiệu?
- Kiểu: Nền tảng nhiều khóa hay 1 khóa cụ thể?

### Pages
- index.php — Hero CTA, featured courses, outcome stats, instructor, testimonials
- courses.php — Course list with filter (chủ đề, cấp độ, giá)
- course-detail.php — Curriculum accordion, instructor, reviews, enrollment CTA
- instructors.php — Instructor profiles
- contact.php — Tư vấn khóa học

### Key Components
- Hero with compelling headline + student outcome stats
- Course card: thumbnail, instructor, duration, lessons, level badge, rating, price, "Đăng ký" CTA
- Curriculum accordion (chapters > lessons)
- Enrollment sticky sidebar: price, countdown discount, enroll button
- Student testimonials with photo, outcome achieved
- Stats banner: students count, courses, rating, completion rate

### Design System — Light Mode
```
Font: Be Vietnam Pro
Primary: #7c3aed | Dark: #5b21b6 | Light: #ede9fe
Accent: #f59e0b | Success: #10b981
Background: #ffffff | Surface: #faf5ff
Radius: rounded-xl cards, rounded-full badges
Style: Energetic, motivational, trustworthy
```

### Design System — Dark Mode
```
Background: #1e1033 | Surface: #2d1f5e | Surface-hover: #3b2d6e
Text: #ede9fe | Text-muted: #c4b5fd
Primary: #a78bfa | Accent: #fbbf24 | Success: #34d399
Border: #3b2d6e
```

### Data
- 8+ courses: name, instructor, duration, lessons, level, price, rating, students, image, curriculum[]
- 4 instructors with bio and expertise
- 3 student success stories
- Stats: 10.000+ học viên, X khóa học, Y giảng viên
