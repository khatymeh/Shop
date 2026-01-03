<?php
/**
 * صفحه لیست محصولات
 * فروشگاه دمنوش‌های گیاهی
 */

require_once 'config/functions.php';

$db = Database::getInstance()->getConnection();

// فیلترها
$categorySlug = sanitize($_GET['category'] ?? '');
$search = sanitize($_GET['search'] ?? '');
$sort = sanitize($_GET['sort'] ?? 'newest');
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 12;
$offset = ($page - 1) * $perPage;

// دریافت دسته‌بندی‌ها برای فیلتر
$categoriesStmt = $db->query("SELECT * FROM categories WHERE is_active = 1 ORDER BY sort_order ASC");
$categories = $categoriesStmt->fetchAll();

// ساخت کوئری محصولات
$where = "WHERE p.is_available = 1";
$params = [];

if ($categorySlug) {
    $where .= " AND c.slug = ?";
    $params[] = $categorySlug;
}

if ($search) {
    $where .= " AND (p.name LIKE ? OR p.description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

// ترتیب‌بندی
$orderBy = match($sort) {
    'price_low' => "ORDER BY COALESCE(p.discount_price, p.price) ASC",
    'price_high' => "ORDER BY COALESCE(p.discount_price, p.price) DESC",
    'popular' => "ORDER BY p.view_count DESC",
    default => "ORDER BY p.created_at DESC"
};

// شمارش کل محصولات
$countSql = "SELECT COUNT(*) FROM products p LEFT JOIN categories c ON p.category_id = c.id $where";
$countStmt = $db->prepare($countSql);
$countStmt->execute($params);
$totalProducts = $countStmt->fetchColumn();
$totalPages = ceil($totalProducts / $perPage);

// دریافت محصولات
$sql = "
    SELECT p.*, c.name as category_name, c.slug as category_slug 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    $where 
    $orderBy 
    LIMIT $perPage OFFSET $offset
";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// نام دسته‌بندی فعلی
$currentCategoryName = '';
if ($categorySlug) {
    foreach ($categories as $cat) {
        if ($cat['slug'] === $categorySlug) {
            $currentCategoryName = $cat['name'];
            break;
        }
    }
}

include 'includes/header.php';
?>

<main class="section">
    <div class="container">
        <!-- عنوان صفحه -->
        <div class="page-header" style="margin-bottom: 30px;">
            <h1 class="section-title" style="margin-bottom: 10px;">
                <?php if ($currentCategoryName): ?>
                    <?= htmlspecialchars($currentCategoryName) ?>
                <?php elseif ($search): ?>
                    نتایج جستجو برای "<?= htmlspecialchars($search) ?>"
                <?php else: ?>
                    همه محصولات
                <?php endif; ?>
            </h1>
            <p class="section-desc"><?= $totalProducts ?> محصول یافت شد</p>
        </div>
        
        <!-- فیلترها -->
        <div class="filters-bar" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; margin-bottom: 30px; padding: 20px; background: var(--color-white); border-radius: var(--radius-md); box-shadow: var(--shadow-sm);">
            
            <!-- فرم جستجو -->
            <form method="GET" action="" style="display: flex; gap: 10px; flex: 1; max-width: 400px;">
                <?php if ($categorySlug): ?>
                    <input type="hidden" name="category" value="<?= $categorySlug ?>">
                <?php endif; ?>
                <input type="text" name="search" class="form-input" placeholder="جستجو در محصولات..." 
                       value="<?= htmlspecialchars($search) ?>" style="flex: 1;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i>
                </button>
            </form>
            
            <!-- دسته‌بندی‌ها -->
            <div class="category-filter" style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="products.php<?= $search ? '?search=' . urlencode($search) : '' ?>" 
                   class="btn <?= !$categorySlug ? 'btn-primary' : 'btn-secondary' ?> btn-sm">
                    همه
                </a>
                <?php foreach ($categories as $category): ?>
                    <a href="products.php?category=<?= $category['slug'] ?><?= $search ? '&search=' . urlencode($search) : '' ?>" 
                       class="btn <?= $categorySlug === $category['slug'] ? 'btn-primary' : 'btn-secondary' ?> btn-sm">
                        <?= htmlspecialchars($category['name']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
            
            <!-- مرتب‌سازی -->
            <select class="form-input" style="width: auto;" onchange="location.href=this.value">
                <option value="products.php?sort=newest<?= $categorySlug ? '&category=' . $categorySlug : '' ?><?= $search ? '&search=' . urlencode($search) : '' ?>" <?= $sort === 'newest' ? 'selected' : '' ?>>
                    جدیدترین
                </option>
                <option value="products.php?sort=price_low<?= $categorySlug ? '&category=' . $categorySlug : '' ?><?= $search ? '&search=' . urlencode($search) : '' ?>" <?= $sort === 'price_low' ? 'selected' : '' ?>>
                    ارزان‌ترین
                </option>
                <option value="products.php?sort=price_high<?= $categorySlug ? '&category=' . $categorySlug : '' ?><?= $search ? '&search=' . urlencode($search) : '' ?>" <?= $sort === 'price_high' ? 'selected' : '' ?>>
                    گران‌ترین
                </option>
                <option value="products.php?sort=popular<?= $categorySlug ? '&category=' . $categorySlug : '' ?><?= $search ? '&search=' . urlencode($search) : '' ?>" <?= $sort === 'popular' ? 'selected' : '' ?>>
                    پربازدیدترین
                </option>
            </select>
        </div>
        
        <!-- لیست محصولات -->
        <?php if (!empty($products)): ?>
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <img src="<?= $product['image'] ?: 'https://placehold.co/300x220/f5f1eb/4a7c59?text=' . urlencode($product['name']) ?>" 
                                 alt="<?= htmlspecialchars($product['name']) ?>">
                            
                            <div class="product-badges">
                                <?php if ($product['discount_price']): ?>
                                    <span class="product-badge">تخفیف</span>
                                <?php endif; ?>
                                <?php if (!$product['is_available'] || $product['stock'] <= 0): ?>
                                    <span class="product-badge sold-out">ناموجود</span>
                                <?php endif; ?>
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
                                <?php if ($product['is_available'] && $product['stock'] > 0): ?>
                                    <button class="btn btn-primary btn-sm" onclick="addToCart(<?= $product['id'] ?>)">
                                        <i class="fas fa-cart-plus"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- صفحه‌بندی -->
            <?php if ($totalPages > 1): ?>
                <div class="pagination" style="display: flex; justify-content: center; gap: 10px; margin-top: 40px;">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?= $page - 1 ?><?= $categorySlug ? '&category=' . $categorySlug : '' ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $sort !== 'newest' ? '&sort=' . $sort : '' ?>" 
                           class="btn btn-secondary btn-sm">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    <?php endif; ?>
                    
                    <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                        <a href="?page=<?= $i ?><?= $categorySlug ? '&category=' . $categorySlug : '' ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $sort !== 'newest' ? '&sort=' . $sort : '' ?>" 
                           class="btn <?= $i === $page ? 'btn-primary' : 'btn-secondary' ?> btn-sm">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>
                    
                    <?php if ($page < $totalPages): ?>
                        <a href="?page=<?= $page + 1 ?><?= $categorySlug ? '&category=' . $categorySlug : '' ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $sort !== 'newest' ? '&sort=' . $sort : '' ?>" 
                           class="btn btn-secondary btn-sm">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h3 class="empty-title">محصولی یافت نشد</h3>
                <p class="empty-desc">متأسفانه محصولی با این مشخصات پیدا نشد. فیلترهای دیگری را امتحان کنید.</p>
                <a href="products.php" class="btn btn-primary">مشاهده همه محصولات</a>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
