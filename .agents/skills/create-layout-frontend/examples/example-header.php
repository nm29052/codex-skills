<?php
/**
 * EXAMPLE HEADER.PHP — Mẫu tham khảo
 * Bao gồm: Skip-to-content, sticky blur header, dark mode toggle,
 * language switcher, mega menu, mobile menu, ARIA labels, breadcrumbs
 */
?>

<!-- Skip to content (Accessibility) -->
<a href="#main-content" class="skip-to-content sr-only focus:not-sr-only">
    Chuyển đến nội dung chính
</a>

<!-- ===== STICKY HEADER ===== -->
<header class="site-header" role="banner">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-20">

            <!-- Logo -->
            <a href="index.php" class="flex items-center gap-2 no-underline" aria-label="<?= SITE_NAME ?> - Về trang chủ">
                <span class="text-2xl font-bold gradient-text"><?= SITE_NAME ?></span>
            </a>

            <!-- Desktop Navigation -->
            <nav aria-label="Điều hướng chính" class="hidden lg:flex items-center gap-1">
                <?php
                $current_page = basename($_SERVER['PHP_SELF']);
                foreach ($nav_items as $item):
                    $is_active = ($current_page === $item['url']) || ($current_page === 'index.php' && $item['url'] === 'index.php');
                ?>
                    <a
                        href="<?= htmlspecialchars($item['url']) ?>"
                        class="nav-link px-4 py-2 rounded-lg text-sm font-medium transition-colors hover:bg-gray-100 dark:hover:bg-gray-800 <?= $is_active ? 'active text-primary font-semibold' : 'text-gray-700 dark:text-gray-300' ?>"
                        <?= $is_active ? 'aria-current="page"' : '' ?>
                    >
                        <?= htmlspecialchars($item['name']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <!-- Right side: Search + Actions -->
            <div class="flex items-center gap-3">

                <!-- Search (Desktop) -->
                <form role="search" aria-label="<?= __('search') ?>" class="hidden md:flex items-center">
                    <label for="header-search" class="sr-only"><?= __('search_placeholder') ?></label>
                    <div class="relative">
                        <input
                            type="search"
                            id="header-search"
                            name="q"
                            placeholder="<?= __('search_placeholder') ?>"
                            autocomplete="off"
                            class="form-input pl-10 pr-4 py-2 w-64 rounded-full text-sm bg-gray-100 dark:bg-gray-800 border-0 focus:ring-2 focus:ring-primary"
                        >
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                </form>

                <!-- Language Switcher -->
                <div class="relative" id="lang-switcher">
                    <button
                        aria-label="Đổi ngôn ngữ"
                        aria-expanded="false"
                        aria-haspopup="true"
                        class="flex items-center gap-1 px-3 py-2 rounded-lg text-sm font-medium hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors"
                        onclick="this.nextElementSibling.classList.toggle('hidden'); this.setAttribute('aria-expanded', this.nextElementSibling.classList.contains('hidden') ? 'false' : 'true')"
                    >
                        <span><?= get_lang() === 'vi' ? '🇻🇳 VI' : '🇺🇸 EN' ?></span>
                        <svg class="w-3 h-3" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="hidden absolute right-0 mt-1 py-1 w-32 bg-white dark:bg-gray-800 rounded-lg shadow-xl border border-gray-100 dark:border-gray-700 z-50" role="menu">
                        <a href="?lang=vi" class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700 <?= get_lang() === 'vi' ? 'font-semibold text-primary' : '' ?>" role="menuitem">
                            🇻🇳 Tiếng Việt
                        </a>
                        <a href="?lang=en" class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700 <?= get_lang() === 'en' ? 'font-semibold text-primary' : '' ?>" role="menuitem">
                            🇺🇸 English
                        </a>
                    </div>
                </div>

                <!-- Dark Mode Toggle -->
                <button
                    id="dark-mode-toggle"
                    class="dark-mode-toggle"
                    aria-label="<?= get_theme_mode() === 'dark' ? __('light_mode') : __('dark_mode') ?>"
                    title="<?= get_theme_mode() === 'dark' ? __('light_mode') : __('dark_mode') ?>"
                >
                    <!-- Sun icon (shown in dark mode) -->
                    <svg class="icon-sun w-4 h-4 absolute top-1/2 left-1 -translate-y-1/2 text-yellow-400" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd"/>
                    </svg>
                    <!-- Moon icon (shown in light mode) -->
                    <svg class="icon-moon w-4 h-4 absolute top-1/2 right-1 -translate-y-1/2 text-gray-600" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/>
                    </svg>
                </button>

                <!-- Cart (Ecommerce only) -->
                <a
                    href="cart.php"
                    class="relative p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors"
                    aria-label="<?= __('cart') ?> (3 sản phẩm)"
                >
                    <svg class="w-6 h-6 text-gray-700 dark:text-gray-300" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/>
                    </svg>
                    <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs font-bold rounded-full flex items-center justify-center" aria-hidden="true">
                        3
                    </span>
                </a>

                <!-- Mobile Menu Toggle -->
                <button
                    id="menu-toggle"
                    class="lg:hidden p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors"
                    aria-label="Mở menu điều hướng"
                    aria-expanded="false"
                    aria-controls="mobile-menu"
                >
                    <svg class="w-6 h-6" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</header>

<!-- ===== MOBILE MENU ===== -->
<div class="overlay fixed inset-0 bg-black/50 z-40 lg:hidden" aria-hidden="true"></div>

<div
    id="mobile-menu"
    class="mobile-menu fixed top-0 left-0 w-80 max-w-[85vw] h-full bg-white dark:bg-gray-900 z-50 lg:hidden overflow-y-auto"
    role="dialog"
    aria-modal="true"
    aria-label="Menu điều hướng"
>
    <!-- Mobile menu header -->
    <div class="flex items-center justify-between p-4 border-b border-gray-200 dark:border-gray-700">
        <span class="text-lg font-bold gradient-text"><?= SITE_NAME ?></span>
        <button
            aria-label="Đóng menu"
            class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800"
            onclick="document.querySelector('.mobile-menu').classList.remove('open'); document.querySelector('.overlay').classList.remove('active'); document.body.style.overflow=''; document.getElementById('menu-toggle').setAttribute('aria-expanded','false');"
        >
            <svg class="w-6 h-6" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- Mobile search -->
    <div class="p-4">
        <form role="search" aria-label="Tìm kiếm trên di động">
            <label for="mobile-search" class="sr-only"><?= __('search_placeholder') ?></label>
            <div class="relative">
                <input
                    type="search"
                    id="mobile-search"
                    name="q"
                    placeholder="<?= __('search_placeholder') ?>"
                    class="form-input pl-10 pr-4 py-3 w-full rounded-xl text-sm bg-gray-100 dark:bg-gray-800 border-0"
                >
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
        </form>
    </div>

    <!-- Mobile nav links -->
    <nav aria-label="Menu di động" class="px-4">
        <ul class="space-y-1">
            <?php foreach ($nav_items as $item):
                $is_active = ($current_page === $item['url']);
            ?>
                <li>
                    <a
                        href="<?= htmlspecialchars($item['url']) ?>"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl text-base font-medium transition-colors <?= $is_active ? 'bg-primary/10 text-primary font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' ?>"
                        <?= $is_active ? 'aria-current="page"' : '' ?>
                    >
                        <span aria-hidden="true"><?= $item['icon'] ?></span>
                        <?= htmlspecialchars($item['name']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <!-- Mobile menu footer -->
    <div class="mt-auto p-4 border-t border-gray-200 dark:border-gray-700">
        <div class="flex items-center justify-between mb-4">
            <span class="text-sm text-gray-500"><?= __('dark_mode') ?></span>
            <button id="mobile-dark-toggle" class="dark-mode-toggle" aria-label="<?= __('dark_mode') ?>">
                <svg class="icon-sun w-4 h-4 absolute top-1/2 left-1 -translate-y-1/2 text-yellow-400" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                </svg>
                <svg class="icon-moon w-4 h-4 absolute top-1/2 right-1 -translate-y-1/2 text-gray-600" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/>
                </svg>
            </button>
        </div>
        <p class="text-xs text-gray-400">© <?= date('Y') ?> <?= SITE_NAME ?>. <?= __('all_rights') ?>.</p>
    </div>
</div>
