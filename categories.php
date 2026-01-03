<?php

require_once 'config/functions.php';

$db = Database::getInstance()->getConnection();

// دریافت دسته‌بندی‌ها با تعداد محصولات
$stmt = $db->query("
    SELECT c.*, COUNT(p.id) as product_count 
    FROM categories c 
    LEFT JOIN products p ON c.id = p.category_id AND p.is_available = 1 
    WHERE c.is_active = 1 
    GROUP BY c.id 
    ORDER BY c.sort_order ASC
");
$categories = $stmt->fetchAll();

include 'includes/header.php';
?>

<main class="section">
    <div class="container">
        <div class="section-header">
            <h1 class="section-title">دسته‌بندی محصولات</h1>
            <p class="section-desc">دمنوش مورد نظر خود را از دسته‌بندی‌های زیر انتخاب کنید</p>
        </div>
        
        <div class="categories-grid" style="grid-template-columns: repeat(2, 1fr); gap: 30px;">
            <?php 
            $icons = ['fa-spa', 'fa-moon', 'fa-brain', 'fa-bolt'];
            $colors = ['#4a7c59', '#8b5cf6', '#f59e0b', '#ef4444'];
            
            foreach ($categories as $index => $category): 
            ?>
                <a href="products.php?category=<?= $category['slug'] ?>" class="category-card" style="display: flex; align-items: center; gap: 25px; padding: 35px; text-align: right;">
                    <div class="category-icon" style="background: <?= $colors[$index % 4] ?>; color: white; width: 80px; height: 80px; font-size: 32px; flex-shrink: 0;">
                        <i class="fas <?= $icons[$index % 4] ?>"></i>
                    </div>
                    <div>
                        <h3 class="category-name" style="font-size: 1.3rem; margin-bottom: 8px;"><?= htmlspecialchars($category['name']) ?></h3>
                        <?php if ($category['description']): ?>
                            <p style="color: var(--color-text-light); font-size: 0.9rem; margin-bottom: 10px;">
                                <?= htmlspecialchars($category['description']) ?>
                            </p>
                        <?php endif; ?>
                        <span style="color: var(--color-primary); font-weight: 500; font-size: 0.9rem;">
                            <?= $category['product_count'] ?> محصول
                            <i class="fas fa-arrow-left" style="margin-right: 5px;"></i>
                        </span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
