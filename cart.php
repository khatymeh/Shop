<?php


require_once 'config/functions.php';

if (!isLoggedIn()) {
    $_SESSION['redirect_after_login'] = 'cart.php';
    redirect('login.php');
}

$db = Database::getInstance()->getConnection();

$stmt = $db->prepare("
    SELECT c.*, p.name, p.slug, p.price, p.discount_price, p.image, p.stock, p.is_available,
           cat.name as category_name
    FROM cart c 
    LEFT JOIN products p ON c.product_id = p.id 
    LEFT JOIN categories cat ON p.category_id = cat.id
    WHERE c.user_id = ?
    ORDER BY c.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$cartItems = $stmt->fetchAll();

$subtotal = 0;
$totalDiscount = 0;

foreach ($cartItems as $item) {
    $itemPrice = $item['discount_price'] ?: $item['price'];
    $subtotal += $itemPrice * $item['quantity'];
    
    if ($item['discount_price']) {
        $totalDiscount += ($item['price'] - $item['discount_price']) * $item['quantity'];
    }
}

$shippingCost = $subtotal >= 500000 ? 0 : 35000; 
$total = $subtotal + $shippingCost;

include 'includes/header.php';
?>

<main class="cart-page">
    <div class="container">
        <div class="cart-header">
            <h1 class="cart-title">سبد خرید شما</h1>
        </div>
        
        <?php if (!empty($cartItems)): ?>
            <div class="cart-content">
                <div class="cart-items">
                    <?php foreach ($cartItems as $item): ?>
                        <div class="cart-item" id="cart-item-<?= $item['product_id'] ?>">
                            <div class="cart-item-image">
                                <a href="product.php?slug=<?= $item['slug'] ?>">
                                    <img src="<?= $item['image'] ?: 'https://placehold.co/100x100/f5f1eb/4a7c59?text=' . urlencode($item['name']) ?>" 
                                         alt="<?= htmlspecialchars($item['name']) ?>">
                                </a>
                            </div>
                            
                            <div class="cart-item-details">
                                <a href="product.php?slug=<?= $item['slug'] ?>">
                                    <h3 class="cart-item-name"><?= htmlspecialchars($item['name']) ?></h3>
                                </a>
                                <span style="color: var(--color-text-light); font-size: 0.85rem;">
                                    <?= htmlspecialchars($item['category_name']) ?>
                                </span>
                                
                                <div class="cart-item-price">
                                    <?php if ($item['discount_price']): ?>
                                        <span style="text-decoration: line-through; color: var(--color-text-light); font-size: 0.85rem;">
                                            <?= formatPrice($item['price']) ?>
                                        </span>
                                        <?= formatPrice($item['discount_price']) ?>
                                    <?php else: ?>
                                        <?= formatPrice($item['price']) ?>
                                    <?php endif; ?>
                                </div>
                                
                                <div style="display: flex; align-items: center; gap: 20px; margin-top: 10px;">
                                    <div class="quantity-control">
                                        <button class="quantity-btn" onclick="updateCartQuantity(<?= $item['product_id'] ?>, 'decrease')">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        <span class="quantity-value"><?= $item['quantity'] ?></span>
                                        <button class="quantity-btn" onclick="updateCartQuantity(<?= $item['product_id'] ?>, 'increase')"
                                                <?= $item['quantity'] >= $item['stock'] ? 'disabled style="opacity:0.5;cursor:not-allowed;"' : '' ?>>
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                    
                                    <button class="cart-item-remove" onclick="removeFromCart(<?= $item['product_id'] ?>)">
                                        <i class="fas fa-trash-alt"></i>
                                        حذف
                                    </button>
                                </div>
                                
                                <?php if (!$item['is_available'] || $item['stock'] <= 0): ?>
                                    <div style="color: var(--color-error); font-size: 0.85rem; margin-top: 10px;">
                                        <i class="fas fa-exclamation-circle"></i>
                                        این محصول ناموجود شده است
                                    </div>
                                <?php elseif ($item['quantity'] > $item['stock']): ?>
                                    <div style="color: var(--color-accent); font-size: 0.85rem; margin-top: 10px;">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        فقط <?= $item['stock'] ?> عدد موجود است
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div style="text-align: left; min-width: 120px;">
                                <div style="font-weight: 700; color: var(--color-primary);">
                                    <?php 
                                    $itemTotal = ($item['discount_price'] ?: $item['price']) * $item['quantity'];
                                    echo formatPrice($itemTotal);
                                    ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="cart-summary">
                    <h3 class="cart-summary-title">خلاصه سفارش</h3>
                    
                    <div class="cart-summary-row">
                        <span>جمع کل محصولات:</span>
                        <span><?= formatPrice($subtotal + $totalDiscount) ?></span>
                    </div>
                    
                    <?php if ($totalDiscount > 0): ?>
                        <div class="cart-summary-row" style="color: var(--color-success);">
                            <span>تخفیف:</span>
                            <span>-<?= formatPrice($totalDiscount) ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <div class="cart-summary-row">
                        <span>هزینه ارسال:</span>
                        <span>
                            <?php if ($shippingCost === 0): ?>
                                <span style="color: var(--color-success);">رایگان</span>
                            <?php else: ?>
                                <?= formatPrice($shippingCost) ?>
                            <?php endif; ?>
                        </span>
                    </div>
                    
                    <?php if ($subtotal < 500000): ?>
                        <div style="background: var(--color-secondary); padding: 12px; border-radius: var(--radius-sm); margin: 15px 0; font-size: 0.85rem; color: var(--color-text-light);">
                            <i class="fas fa-info-circle" style="color: var(--color-primary);"></i>
                            با خرید <?= formatPrice(500000 - $subtotal) ?> دیگر، ارسال رایگان می‌شود!
                        </div>
                    <?php endif; ?>
                    
                    <div class="cart-summary-total">
                        <span>مبلغ قابل پرداخت:</span>
                        <span><?= formatPrice($total) ?></span>
                    </div>
                    
                    <button class="btn btn-primary btn-lg" style="width: 100%;" onclick="alert('این یک دمو است. در نسخه واقعی به درگاه پرداخت متصل می‌شود.')">
                        <i class="fas fa-credit-card"></i>
                        پرداخت و ثبت سفارش
                    </button>
                    
                    <a href="products.php" class="btn btn-secondary" style="width: 100%; margin-top: 10px;">
                        <i class="fas fa-arrow-right"></i>
                        ادامه خرید
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h3 class="empty-title">سبد خرید شما خالی است</h3>
                <p class="empty-desc">محصولات مورد علاقه خود را به سبد خرید اضافه کنید</p>
                <a href="products.php" class="btn btn-primary">مشاهده محصولات</a>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
