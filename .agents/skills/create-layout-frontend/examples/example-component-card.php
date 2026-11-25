<?php
/**
 * EXAMPLE COMPONENT: Product Card
 * Demonstrates the reusable component pattern for includes/components/
 *
 * Usage:
 *   <?php render_product_card($product); ?>
 *   or
 *   <?php include 'includes/components/card-product.php'; ?>
 *   (with $product variable set before include)
 */

/**
 * Render a product card
 * @param array $product Product data from config.php
 * @param string $size 'default' | 'small' | 'large'
 */
function render_product_card($product, $size = 'default') {
    $badge_classes = [
        'hot' => 'bg-red-500 text-white',
        'new' => 'bg-emerald-500 text-white',
        'bestseller' => 'bg-amber-500 text-white',
        'sale' => 'bg-orange-500 text-white',
    ];

    $badge_labels = [
        'hot' => 'Hot 🔥',
        'new' => 'Mới',
        'bestseller' => 'Bán chạy',
        'sale' => 'Sale',
    ];

    $has_discount = $product['discount_pct'] > 0;
    $badge_type = $product['badge'] ?? '';
    $badge_class = $badge_classes[$badge_type] ?? '';
    $badge_label = $badge_labels[$badge_type] ?? '';
    ?>

    <article
        class="card-hover bg-white dark:bg-gray-800 rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-700 group"
        aria-label="<?= htmlspecialchars($product['name']) ?> - <?= format_price($product['price']) ?>"
    >
        <!-- Product Image -->
        <a
            href="product-detail.php?id=<?= $product['id'] ?>"
            class="block relative img-zoom"
            aria-label="Xem chi tiết <?= htmlspecialchars($product['name']) ?>"
        >
            <img
                src="<?= htmlspecialchars($product['image']) ?>"
                alt="<?= htmlspecialchars($product['name']) ?>"
                loading="lazy"
                width="400"
                height="400"
                decoding="async"
                class="w-full aspect-square object-cover"
            >

            <!-- Discount Badge -->
            <?php if ($has_discount): ?>
                <span
                    class="absolute top-3 left-3 px-2 py-1 rounded-lg bg-red-500 text-white text-xs font-bold"
                    aria-label="Giảm giá <?= $product['discount_pct'] ?>%"
                >
                    -<?= $product['discount_pct'] ?>%
                </span>
            <?php endif; ?>

            <!-- Status Badge -->
            <?php if ($badge_type && $badge_class): ?>
                <span
                    class="absolute top-3 right-3 px-2 py-1 rounded-lg <?= $badge_class ?> text-xs font-bold badge-hot"
                    aria-label="<?= $badge_label ?>"
                >
                    <?= $badge_label ?>
                </span>
            <?php endif; ?>

            <!-- Quick View Overlay (hover) -->
            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-colors duration-300 flex items-center justify-center">
                <span class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 bg-white dark:bg-gray-800 text-gray-900 dark:text-white px-4 py-2 rounded-full text-sm font-medium shadow-lg">
                    <?= __('view_detail') ?>
                </span>
            </div>
        </a>

        <!-- Product Info -->
        <div class="p-4">
            <!-- Category -->
            <span class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">
                <?= htmlspecialchars($product['category']) ?>
            </span>

            <!-- Product Name -->
            <h3 class="mt-1 mb-2">
                <a
                    href="product-detail.php?id=<?= $product['id'] ?>"
                    class="text-sm font-semibold text-gray-900 dark:text-white hover:text-primary dark:hover:text-primary transition-colors line-clamp-2"
                >
                    <?= htmlspecialchars($product['name']) ?>
                </a>
            </h3>

            <!-- Rating -->
            <div class="flex items-center gap-1 mb-2">
                <?= render_stars($product['rating']) ?>
                <span class="text-xs text-gray-500 dark:text-gray-400 ml-1">
                    (<?= number_format($product['review_count']) ?> <?= __('reviews') ?>)
                </span>
            </div>

            <!-- Price -->
            <div class="flex items-center gap-2 mb-3">
                <span class="text-lg font-bold text-red-600 dark:text-red-400" aria-label="Giá hiện tại">
                    <?= format_price($product['price']) ?>
                </span>
                <?php if ($has_discount): ?>
                    <del class="text-sm text-gray-400" aria-label="Giá gốc">
                        <?= format_price($product['original_price']) ?>
                    </del>
                <?php endif; ?>
            </div>

            <!-- Stock Status -->
            <?php if ($product['stock'] > 0 && $product['stock'] <= 5): ?>
                <p class="text-xs text-orange-500 mb-2" aria-live="polite">
                    ⚡ Chỉ còn <?= $product['stock'] ?> sản phẩm
                </p>
            <?php elseif ($product['stock'] <= 0): ?>
                <p class="text-xs text-red-500 mb-2"><?= __('out_of_stock') ?></p>
            <?php endif; ?>

            <!-- Add to Cart Button -->
            <button
                class="w-full btn-primary justify-center text-sm <?= $product['stock'] <= 0 ? 'opacity-50 cursor-not-allowed' : '' ?>"
                <?= $product['stock'] <= 0 ? 'disabled' : '' ?>
                aria-label="<?= __('add_to_cart') ?> <?= htmlspecialchars($product['name']) ?>"
                onclick="addToCart(<?= $product['id'] ?>)"
            >
                <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/>
                </svg>
                <?= __('add_to_cart') ?>
            </button>
        </div>
    </article>

    <?php
}

/**
 * Render a grid of product cards
 * @param array $products Array of product data
 * @param int $columns Number of columns on desktop (2-6)
 * @param string $size Card size variant
 */
function render_product_grid($products, $columns = 4, $size = 'default') {
    $grid_cols = [
        2 => 'sm:grid-cols-2',
        3 => 'sm:grid-cols-2 lg:grid-cols-3',
        4 => 'sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4',
        5 => 'sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5',
        6 => 'sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6',
    ];
    $col_class = $grid_cols[$columns] ?? $grid_cols[4];
    ?>

    <div class="grid grid-cols-1 <?= $col_class ?> gap-4 lg:gap-6 stagger-container">
        <?php foreach ($products as $product): ?>
            <?php render_product_card($product, $size); ?>
        <?php endforeach; ?>
    </div>

    <?php
}
?>
