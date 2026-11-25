<?php
/**
 * EXAMPLE FOOTER.PHP — Mẫu tham khảo
 * Bao gồm: Multi-column footer, newsletter, social links, payment icons,
 * back-to-top button, schema markup, ARIA labels
 */
?>

<!-- ===== FOOTER ===== -->
<footer class="bg-gray-900 dark:bg-gray-950 text-gray-300" role="contentinfo">

    <!-- Main Footer -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">

            <!-- Column 1: Brand Info -->
            <div class="lg:col-span-1">
                <a href="index.php" class="inline-block mb-4" aria-label="<?= SITE_NAME ?> - Về trang chủ">
                    <span class="text-2xl font-bold text-white"><?= SITE_NAME ?></span>
                </a>
                <p class="text-gray-400 text-sm leading-relaxed mb-4">
                    <?= __('footer_desc') ?>
                </p>
                <address class="not-italic text-sm text-gray-400 space-y-2">
                    <p class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-primary flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <?= SITE_ADDRESS ?>
                    </p>
                    <p class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-primary flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <a href="tel:<?= str_replace(' ', '', SITE_PHONE) ?>" class="hover:text-white transition-colors">
                            <?= SITE_PHONE ?>
                        </a>
                    </p>
                    <p class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-primary flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <a href="mailto:<?= SITE_EMAIL ?>" class="hover:text-white transition-colors">
                            <?= SITE_EMAIL ?>
                        </a>
                    </p>
                </address>
            </div>

            <!-- Column 2: Quick Links -->
            <nav aria-label="Liên kết nhanh">
                <h3 class="text-white font-semibold text-lg mb-4">Liên kết nhanh</h3>
                <ul class="space-y-3">
                    <?php foreach ($nav_items as $item): ?>
                        <li>
                            <a href="<?= htmlspecialchars($item['url']) ?>" class="text-gray-400 hover:text-white transition-colors text-sm flex items-center gap-2">
                                <svg class="w-3 h-3 text-primary" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                                </svg>
                                <?= htmlspecialchars($item['name']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <!-- Column 3: Customer Support -->
            <nav aria-label="Hỗ trợ khách hàng">
                <h3 class="text-white font-semibold text-lg mb-4">Hỗ trợ</h3>
                <ul class="space-y-3">
                    <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">Hướng dẫn mua hàng</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">Chính sách đổi trả</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">Chính sách bảo hành</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">Phương thức thanh toán</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">Câu hỏi thường gặp</a></li>
                </ul>
            </nav>

            <!-- Column 4: Newsletter -->
            <div>
                <h3 class="text-white font-semibold text-lg mb-4"><?= __('newsletter') ?></h3>
                <p class="text-gray-400 text-sm mb-4">Nhận thông tin ưu đãi và sản phẩm mới nhất</p>
                <form aria-label="Đăng ký nhận tin" class="flex flex-col gap-3">
                    <label for="newsletter-email" class="sr-only"><?= __('newsletter_placeholder') ?></label>
                    <div class="flex">
                        <input
                            type="email"
                            id="newsletter-email"
                            name="email"
                            placeholder="<?= __('newsletter_placeholder') ?>"
                            required
                            aria-required="true"
                            class="flex-1 px-4 py-3 rounded-l-xl bg-gray-800 border border-gray-700 text-white text-sm placeholder-gray-500 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary"
                        >
                        <button
                            type="submit"
                            class="px-5 py-3 rounded-r-xl bg-primary hover:bg-primary-dark text-white font-semibold text-sm transition-colors"
                            aria-label="<?= __('subscribe') ?>"
                        >
                            <?= __('subscribe') ?>
                        </button>
                    </div>
                </form>

                <!-- Social Links -->
                <div class="mt-6">
                    <h4 class="text-white font-medium text-sm mb-3"><?= __('follow_us') ?></h4>
                    <div class="flex items-center gap-3">
                        <?php foreach ($social_links as $social): ?>
                            <a
                                href="<?= htmlspecialchars($social['url']) ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="<?= htmlspecialchars($social['name']) ?>"
                                class="w-10 h-10 rounded-full bg-gray-800 hover:bg-primary flex items-center justify-center transition-colors"
                            >
                                <span class="text-sm" aria-hidden="true">
                                    <?php
                                    $icons = ['facebook' => '📘', 'instagram' => '📸', 'youtube' => '▶️', 'tiktok' => '🎵', 'zalo' => '💬'];
                                    echo $icons[$social['icon']] ?? '🔗';
                                    ?>
                                </span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Methods -->
    <div class="border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-3 flex-wrap">
                    <span class="text-xs text-gray-500">Phương thức thanh toán:</span>
                    <?php foreach ($payment_methods as $method): ?>
                        <span class="px-3 py-1 bg-gray-800 rounded text-xs text-gray-400 font-medium">
                            <?= $method ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Copyright -->
    <div class="border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <p class="text-center text-xs text-gray-500">
                © <?= date('Y') ?> <?= SITE_NAME ?>. <?= __('all_rights') ?> <?= SITE_NAME ?>.
            </p>
        </div>
    </div>
</footer>

<!-- ===== BACK TO TOP BUTTON ===== -->
<button
    id="back-to-top"
    class="fixed bottom-6 right-6 w-12 h-12 rounded-full bg-primary hover:bg-primary-dark text-white shadow-lg flex items-center justify-center transition-all duration-300 opacity-0 pointer-events-none z-40"
    aria-label="<?= __('back_to_top') ?>"
>
    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
    </svg>
</button>
