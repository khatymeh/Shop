<?php


require_once 'config/functions.php';

$db = Database::getInstance()->getConnection();

$categoriesStmt = $db->query("SELECT * FROM categories WHERE is_active = 1 ORDER BY sort_order ASC");
$categories = $categoriesStmt->fetchAll();

$featuredStmt = $db->query("
    SELECT p.*, c.name as category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.is_featured = 1 AND p.is_available = 1 
    ORDER BY p.created_at DESC 
    LIMIT 8
");
$featuredProducts = $featuredStmt->fetchAll();

$latestStmt = $db->query("
    SELECT p.*, c.name as category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.is_available = 1 
    ORDER BY p.created_at DESC 
    LIMIT 4
");
$latestProducts = $latestStmt->fetchAll();

include 'includes/header.php';
?>

<section class="hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-text">
                <h1 class="hero-title">
                    آرامش طبیعی در هر <span>فنجان</span>
                </h1>
                <p class="hero-desc">
                    با دمنوش‌های گیاهی ما، لحظاتی از آرامش و سلامتی را تجربه کنید. 
                    محصولات ما از بهترین گیاهان دارویی ایران تهیه شده‌اند.
                </p>
                <div class="hero-buttons">
                    <a href="products.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-shopping-bag"></i>
                        مشاهده محصولات
                    </a>
                    <a href="about.php" class="btn btn-outline btn-lg">
                        درباره ما
                    </a>
                </div>
            </div>
            <div class="hero-image">
                <img src="assets/images/header.jpg" alt="دمنوش گیاهی" >
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">دسته‌بندی محصولات</h2>
            <p class="section-desc">دمنوش مورد نظر خود را از دسته‌بندی‌های زیر انتخاب کنید</p>
        </div>
        
        <div class="categories-grid">
            <?php 
            $icons = ['fa-spa', 'fa-moon', 'fa-brain', 'fa-bolt'];
            foreach ($categories as $index => $category): 
            ?>
                <a href="products.php?category=<?= $category['slug'] ?>" class="category-card">
                    <div class="category-icon">
                        <i class="fas <?= $icons[$index % 4] ?>"></i>
                    </div>
                    <h3 class="category-name"><?= htmlspecialchars($category['name']) ?></h3>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if (!empty($featuredProducts)): ?>
<section class="section" style="background: var(--color-secondary);">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">محصولات ویژه</h2>
            <p class="section-desc">محبوب‌ترین دمنوش‌های ما را ببینید</p>
        </div>
        
        <div class="products-grid">
            <?php foreach ($featuredProducts as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?= $product['image'] ?: 'https://placehold.co/300x220/f5f1eb/4a7c59?text=' . urlencode($product['name']) ?>" 
                             alt="<?= htmlspecialchars($product['name']) ?>">
                        
                        <?php if ($product['discount_price']): ?>
                            <div class="product-badges">
                                <span class="product-badge">تخفیف</span>
                            </div>
                        <?php endif; ?>
                        
                        <div class="product-actions">
                            <button class="product-action-btn <?= isFavorite($product['id']) ? 'favorited' : '' ?>" 
                                    onclick="toggleFavorite(<?= $product['id'] ?>, this)" title="افزودن به علاقه‌مندی‌ها">
                                <i class="fas fa-heart"></i>
                            </button>
                            <a href="product.php?slug=<?= $product['slug'] ?>" class="product-action-btn" title="مشاهده محصول">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </div>
                    
                    <div class="product-info">
                        <span class="product-category"><?= htmlspecialchars($product['category_name']) ?></span>
                        <h3 class="product-name"><?= htmlspecialchars($product['name']) ?></h3>
                        
                        <div class="product-footer">
                            <div class="product-price">
                                <?php if ($product['discount_price']): ?>
                                    <span style="text-decoration: line-through; color: var(--color-text-light); font-size: 0.85rem;">
                                        <?= formatPrice($product['price']) ?>
                                    </span>
                                    <br>
                                    <?= formatPrice($product['discount_price']) ?>
                                <?php else: ?>
                                    <?= formatPrice($product['price']) ?>
                                <?php endif; ?>
                            </div>
                            <button class="btn btn-primary btn-sm" onclick="addToCart(<?= $product['id'] ?>)">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div style="text-align: center; margin-top: 40px;">
            <a href="products.php" class="btn btn-outline btn-lg">
                مشاهده همه محصولات
                <i class="fas fa-arrow-left"></i>
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- بخش ویژگی‌ها -->
<section class="section">
    <div class="container">
        <div class="features-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px;">
            <div class="feature-item" style="text-align: center; padding: 30px;">
                <div style="width: 70px; height: 70px; background: var(--color-primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: white; font-size: 24px;">
                    <i class="fas fa-leaf"></i>
                </div>
                <h3 style="margin-bottom: 10px; font-weight: 600;">۱۰۰٪ طبیعی</h3>
                <p style="color: var(--color-text-light); font-size: 0.9rem;">تمام محصولات ما از گیاهان طبیعی و ارگانیک تهیه شده‌اند</p>
            </div>
            
            <div class="feature-item" style="text-align: center; padding: 30px;">
                <div style="width: 70px; height: 70px; background: var(--color-primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: white; font-size: 24px;">
                    <i class="fas fa-truck"></i>
                </div>
                <h3 style="margin-bottom: 10px; font-weight: 600;">ارسال سریع</h3>
                <p style="color: var(--color-text-light); font-size: 0.9rem;">ارسال به تمام نقاط کشور در کمترین زمان ممکن</p>
            </div>
            
            <div class="feature-item" style="text-align: center; padding: 30px;">
                <div style="width: 70px; height: 70px; background: var(--color-primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: white; font-size: 24px;">
                    <i class="fas fa-award"></i>
                </div>
                <h3 style="margin-bottom: 10px; font-weight: 600;">کیفیت تضمینی</h3>
                <p style="color: var(--color-text-light); font-size: 0.9rem;">ضمانت بازگشت وجه در صورت عدم رضایت</p>
            </div>
            
            <div class="feature-item" style="text-align: center; padding: 30px;">
                <div style="width: 70px; height: 70px; background: var(--color-primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: white; font-size: 24px;">
                    <i class="fas fa-headset"></i>
                </div>
                <h3 style="margin-bottom: 10px; font-weight: 600;">پشتیبانی ۲۴/۷</h3>
                <p style="color: var(--color-text-light); font-size: 0.9rem;">پاسخگویی به سوالات شما در تمام ساعات شبانه‌روز</p>
            </div>
        </div>
    </div>
</section>

<!-- بخش جدیدترین محصولات -->
<?php if (!empty($latestProducts)): ?>
<section class="section" style="background: var(--color-secondary);">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">جدیدترین محصولات</h2>
            <p class="section-desc">آخرین دمنوش‌های اضافه شده به فروشگاه</p>
        </div>
        
        <div class="products-grid">
            <?php foreach ($latestProducts as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?= $product['image'] ?: 'https://placehold.co/300x220/f5f1eb/4a7c59?text=' . urlencode($product['name']) ?>" 
                             alt="<?= htmlspecialchars($product['name']) ?>">
                        
                        <div class="product-badges">
                            <span class="product-badge" style="background: var(--color-accent);">جدید</span>
                        </div>
                        
                        <div class="product-actions">
                            <button class="product-action-btn <?= isFavorite($product['id']) ? 'favorited' : '' ?>" 
                                    onclick="toggleFavorite(<?= $product['id'] ?>, this)" title="افزودن به علاقه‌مندی‌ها">
                                <i class="fas fa-heart"></i>
                            </button>
                            <a href="product.php?slug=<?= $product['slug'] ?>" class="product-action-btn" title="مشاهده محصول">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </div>
                    
                    <div class="product-info">
                        <span class="product-category"><?= htmlspecialchars($product['category_name']) ?></span>
                        <h3 class="product-name"><?= htmlspecialchars($product['name']) ?></h3>
                        
                        <div class="product-footer">
                            <div class="product-price">
                                <?php if ($product['discount_price']): ?>
                                    <span style="text-decoration: line-through; color: var(--color-text-light); font-size: 0.85rem;">
                                        <?= formatPrice($product['price']) ?>
                                    </span>
                                    <br>
                                    <?= formatPrice($product['discount_price']) ?>
                                <?php else: ?>
                                    <?= formatPrice($product['price']) ?>
                                <?php endif; ?>
                            </div>
                            <button class="btn btn-primary btn-sm" onclick="addToCart(<?= $product['id'] ?>)">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
