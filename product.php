<?php
/**
 * صفحه جزئیات محصول
 * فروشگاه دمنوش‌های گیاهی
 */

require_once 'config/functions.php';

$db = Database::getInstance()->getConnection();

// دریافت اسلاگ محصول
$slug = sanitize($_GET['slug'] ?? '');

if (empty($slug)) {
    redirect('products.php');
}

// دریافت اطلاعات محصول
$stmt = $db->prepare("
    SELECT p.*, c.name as category_name, c.slug as category_slug 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.slug = ?
");
$stmt->execute([$slug]);
$product = $stmt->fetch();

if (!$product) {
    redirect('products.php');
}

// افزایش تعداد بازدید
$db->prepare("UPDATE products SET view_count = view_count + 1 WHERE id = ?")->execute([$product['id']]);

// دریافت نظرات تأیید شده
$commentsStmt = $db->prepare("
    SELECT cm.*, u.first_name, u.last_name 
    FROM comments cm 
    LEFT JOIN users u ON cm.user_id = u.id 
    WHERE cm.product_id = ? AND cm.is_approved = 1 
    ORDER BY cm.created_at DESC
");
$commentsStmt->execute([$product['id']]);
$comments = $commentsStmt->fetchAll();

// دریافت محصولات مشابه
$relatedStmt = $db->prepare("
    SELECT p.*, c.name as category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.category_id = ? AND p.id != ? AND p.is_available = 1 
    ORDER BY RAND() 
    LIMIT 4
");
$relatedStmt->execute([$product['category_id'], $product['id']]);
$relatedProducts = $relatedStmt->fetchAll();

include 'includes/header.php';
?>

<main class="product-page">
    <div class="container">
        <!-- مسیر صفحه -->
        <nav class="breadcrumb" style="margin-bottom: 30px; font-size: 0.9rem; color: var(--color-text-light);">
            <a href="index.php">صفحه اصلی</a>
            <i class="fas fa-chevron-left" style="margin: 0 10px; font-size: 0.7rem;"></i>
            <a href="products.php">محصولات</a>
            <i class="fas fa-chevron-left" style="margin: 0 10px; font-size: 0.7rem;"></i>
            <a href="products.php?category=<?= $product['category_slug'] ?>"><?= htmlspecialchars($product['category_name']) ?></a>
            <i class="fas fa-chevron-left" style="margin: 0 10px; font-size: 0.7rem;"></i>
            <span style="color: var(--color-text);"><?= htmlspecialchars($product['name']) ?></span>
        </nav>
        
        <!-- جزئیات محصول -->
        <div class="product-detail">
            <div class="product-gallery">
                <div class="product-main-image">
                    <img src="<?= $product['image'] ?: 'https://placehold.co/500x500/f5f1eb/4a7c59?text=' . urlencode($product['name']) ?>" 
                         alt="<?= htmlspecialchars($product['name']) ?>">
                </div>
            </div>
            
            <div class="product-detail-info">
                <span class="product-detail-category"><?= htmlspecialchars($product['category_name']) ?></span>
                <h1 class="product-detail-name"><?= htmlspecialchars($product['name']) ?></h1>
                
                <div class="product-detail-price">
                    <?php if ($product['discount_price']): ?>
                        <span style="text-decoration: line-through; color: var(--color-text-light); font-size: 1.2rem; margin-left: 15px;">
                            <?= formatPrice($product['price']) ?>
                        </span>
                        <?= formatPrice($product['discount_price']) ?>
                        <span style="background: var(--color-accent); color: white; padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; margin-right: 15px;">
                            <?= round((($product['price'] - $product['discount_price']) / $product['price']) * 100) ?>% تخفیف
                        </span>
                    <?php else: ?>
                        <?= formatPrice($product['price']) ?>
                    <?php endif; ?>
                </div>
                
                <?php if ($product['short_description']): ?>
                    <p class="product-detail-desc"><?= nl2br(htmlspecialchars($product['short_description'])) ?></p>
                <?php endif; ?>
                
                <!-- وضعیت موجودی -->
                <div style="margin-bottom: 25px;">
                    <?php if ($product['is_available'] && $product['stock'] > 0): ?>
                        <span style="color: var(--color-success); font-weight: 500;">
                            <i class="fas fa-check-circle"></i>
                            موجود در انبار (<?= $product['stock'] ?> عدد)
                        </span>
                    <?php else: ?>
                        <span style="color: var(--color-error); font-weight: 500;">
                            <i class="fas fa-times-circle"></i>
                            ناموجود
                        </span>
                    <?php endif; ?>
                </div>
                
                <div class="product-detail-actions">
                    <?php if ($product['is_available'] && $product['stock'] > 0): ?>
                        <button class="btn btn-primary btn-lg" onclick="addToCart(<?= $product['id'] ?>)">
                            <i class="fas fa-cart-plus"></i>
                            افزودن به سبد خرید
                        </button>
                    <?php else: ?>
                        <button class="btn btn-secondary btn-lg" disabled>
                            <i class="fas fa-ban"></i>
                            ناموجود
                        </button>
                    <?php endif; ?>
                    
                    <button class="btn <?= isFavorite($product['id']) ? 'btn-primary' : 'btn-outline' ?>" 
                            onclick="toggleFavorite(<?= $product['id'] ?>, this)">
                        <i class="fas fa-heart"></i>
                    </button>
                </div>
                
                <!-- اطلاعات اضافی -->
                <div style="margin-top: 30px; padding-top: 25px; border-top: 1px solid var(--color-border);">
                    <div style="display: flex; gap: 30px; flex-wrap: wrap; color: var(--color-text-light); font-size: 0.9rem;">
                        <div>
                            <i class="fas fa-truck"></i>
                            ارسال رایگان بالای ۵۰۰ هزار تومان
                        </div>
                        <div>
                            <i class="fas fa-undo"></i>
                            ۷ روز ضمانت بازگشت
                        </div>
                        <div>
                            <i class="fas fa-shield-alt"></i>
                            ضمانت اصالت کالا
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- توضیحات کامل -->
        <?php if ($product['description']): ?>
            <div class="comments-section" style="margin-top: 40px;">
                <h2 class="comments-title">توضیحات محصول</h2>
                <div style="color: var(--color-text-light); line-height: 2;">
                    <?= nl2br(htmlspecialchars($product['description'])) ?>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- بخش نظرات -->
        <div class="comments-section">
            <h2 class="comments-title">نظرات کاربران (<?= count($comments) ?>)</h2>
            
            <!-- فرم ثبت نظر -->
            <?php if (isLoggedIn()): ?>
                <form class="comment-form" onsubmit="submitComment(event)">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <div class="form-group">
                        <label class="form-label">نظر شما</label>
                        <textarea name="content" class="form-input" rows="4" placeholder="نظر خود را درباره این محصول بنویسید..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i>
                        ثبت نظر
                    </button>
                </form>
            <?php else: ?>
                <div style="text-align: center; padding: 30px; background: var(--color-secondary); border-radius: var(--radius-md); margin-bottom: 30px;">
                    <p style="margin-bottom: 15px;">برای ثبت نظر ابتدا وارد حساب کاربری خود شوید</p>
                    <a href="login.php" class="btn btn-primary btn-sm">ورود / ثبت‌نام</a>
                </div>
            <?php endif; ?>
            
            <!-- لیست نظرات -->
            <?php if (!empty($comments)): ?>
                <div class="comment-list">
                    <?php foreach ($comments as $comment): ?>
                        <div class="comment-item">
                            <div class="comment-header">
                                <span class="comment-author">
                                    <i class="fas fa-user-circle" style="margin-left: 5px;"></i>
                                    <?= htmlspecialchars($comment['first_name'] . ' ' . $comment['last_name']) ?>
                                </span>
                                <span class="comment-date"><?= toPersianDate($comment['created_at']) ?></span>
                            </div>
                            <p class="comment-content"><?= nl2br(htmlspecialchars($comment['content'])) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state" style="padding: 40px;">
                    <div class="empty-icon" style="font-size: 40px;">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h3 class="empty-title">هنوز نظری ثبت نشده</h3>
                    <p class="empty-desc">اولین نفری باشید که نظر می‌دهید!</p>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- محصولات مشابه -->
        <?php if (!empty($relatedProducts)): ?>
            <section class="section" style="padding-top: 60px;">
                <div class="section-header">
                    <h2 class="section-title">محصولات مشابه</h2>
                </div>
                
                <div class="products-grid">
                    <?php foreach ($relatedProducts as $related): ?>
                        <div class="product-card">
                            <div class="product-image">
                                <img src="<?= $related['image'] ?: 'https://placehold.co/300x220/f5f1eb/4a7c59?text=' . urlencode($related['name']) ?>" 
                                     alt="<?= htmlspecialchars($related['name']) ?>">
                                
                                <div class="product-actions">
                                    <button class="product-action-btn <?= isFavorite($related['id']) ? 'favorited' : '' ?>" 
                                            onclick="toggleFavorite(<?= $related['id'] ?>, this)">
                                        <i class="fas fa-heart"></i>
                                    </button>
                                    <a href="product.php?slug=<?= $related['slug'] ?>" class="product-action-btn">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                            
                            <div class="product-info">
                                <span class="product-category"><?= htmlspecialchars($related['category_name']) ?></span>
                                <h3 class="product-name"><?= htmlspecialchars($related['name']) ?></h3>
                                
                                <div class="product-footer">
                                    <div class="product-price">
                                        <?php if ($related['discount_price']): ?>
                                            <?= formatPrice($related['discount_price']) ?>
                                        <?php else: ?>
                                            <?= formatPrice($related['price']) ?>
                                        <?php endif; ?>
                                    </div>
                                    <button class="btn btn-primary btn-sm" onclick="addToCart(<?= $related['id'] ?>)">
                                        <i class="fas fa-cart-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
