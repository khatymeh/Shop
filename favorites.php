<?php
/**
 * صفحه علاقه‌مندی‌ها
 * فروشگاه دمنوش‌های گیاهی
 */

require_once 'config/functions.php';

// بررسی ورود کاربر
if (!isLoggedIn()) {
    $_SESSION['redirect_after_login'] = 'favorites.php';
    redirect('login.php');
}

$db = Database::getInstance()->getConnection();

// دریافت علاقه‌مندی‌ها
$stmt = $db->prepare("
    SELECT f.*, p.name, p.slug, p.price, p.discount_price, p.image, p.stock, p.is_available,
           c.name as category_name
    FROM favorites f 
    LEFT JOIN products p ON f.product_id = p.id 
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE f.user_id = ?
    ORDER BY f.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$favorites = $stmt->fetchAll();

include 'includes/header.php';
?>

<main class="section">
    <div class="container">
        <div class="page-header" style="margin-bottom: 30px;">
            <h1 class="section-title">علاقه‌مندی‌های من</h1>
            <p class="section-desc"><?= count($favorites) ?> محصول در لیست علاقه‌مندی‌ها</p>
        </div>
        
        <?php if (!empty($favorites)): ?>
            <div class="products-grid">
                <?php foreach ($favorites as $item): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <img src="<?= $item['image'] ?: 'https://placehold.co/300x220/f5f1eb/4a7c59?text=' . urlencode($item['name']) ?>" 
                                 alt="<?= htmlspecialchars($item['name']) ?>">
                            
                            <div class="product-badges">
                                <?php if ($item['discount_price']): ?>
                                    <span class="product-badge">تخفیف</span>
                                <?php endif; ?>
                                <?php if (!$item['is_available'] || $item['stock'] <= 0): ?>
                                    <span class="product-badge sold-out">ناموجود</span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="product-actions" style="opacity: 1; transform: none;">
                                <button class="product-action-btn favorited" 
                                        onclick="toggleFavorite(<?= $item['product_id'] ?>, this); this.closest('.product-card').remove();" 
                                        title="حذف از علاقه‌مندی‌ها">
                                    <i class="fas fa-heart"></i>
                                </button>
                                <a href="product.php?slug=<?= $item['slug'] ?>" class="product-action-btn" title="مشاهده محصول">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                        
                        <div class="product-info">
                            <span class="product-category"><?= htmlspecialchars($item['category_name']) ?></span>
                            <h3 class="product-name"><?= htmlspecialchars($item['name']) ?></h3>
                            
                            <div class="product-footer">
                                <div class="product-price">
                                    <?php if ($item['discount_price']): ?>
                                        <span style="text-decoration: line-through; color: var(--color-text-light); font-size: 0.85rem;">
                                            <?= formatPrice($item['price']) ?>
                                        </span>
                                        <br>
                                        <?= formatPrice($item['discount_price']) ?>
                                    <?php else: ?>
                                        <?= formatPrice($item['price']) ?>
                                    <?php endif; ?>
                                </div>
                                <?php if ($item['is_available'] && $item['stock'] > 0): ?>
                                    <button class="btn btn-primary btn-sm" onclick="addToCart(<?= $item['product_id'] ?>)">
                                        <i class="fas fa-cart-plus"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-heart"></i>
                </div>
                <h3 class="empty-title">لیست علاقه‌مندی‌های شما خالی است</h3>
                <p class="empty-desc">محصولات مورد علاقه خود را با کلیک روی آیکون قلب به این لیست اضافه کنید</p>
                <a href="products.php" class="btn btn-primary">مشاهده محصولات</a>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
