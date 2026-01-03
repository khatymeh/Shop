<?php
/**
 * مدیریت محصولات
 */

require_once '../config/functions.php';

if (!isAdmin()) {
    redirect('login.php');
}

$db = Database::getInstance()->getConnection();

// حذف محصول
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $db->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    setFlashMessage('محصول با موفقیت حذف شد', 'success');
    redirect('products.php');
}

// دریافت محصولات
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

$totalProducts = $db->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalPages = ceil($totalProducts / $perPage);

$products = $db->query("
    SELECT p.*, c.name as category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    ORDER BY p.created_at DESC 
    LIMIT $perPage OFFSET $offset
")->fetchAll();

include 'includes/header.php';
?>

<div class="admin-content-header">
    <h1 class="admin-content-title">مدیریت محصولات</h1>
    <a href="product-edit.php" class="btn btn-primary">
        <i class="fas fa-plus"></i>
        افزودن محصول
    </a>
</div>

<?php 
$flash = getFlashMessage();
if ($flash): ?>
    <div class="alert alert-<?= $flash['type'] ?>"><?= $flash['message'] ?></div>
<?php endif; ?>

<div class="admin-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>تصویر</th>
                <th>نام محصول</th>
                <th>دسته‌بندی</th>
                <th>قیمت</th>
                <th>موجودی</th>
                <th>وضعیت</th>
                <th>عملیات</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td>
                        <img src="<?= $product['image'] ?: 'https://placehold.co/50x50/f5f1eb/4a7c59?text=P' ?>" 
                             alt="<?= htmlspecialchars($product['name']) ?>"
                             style="width: 50px; height: 50px; border-radius: var(--radius-sm); object-fit: cover;">
                    </td>
                    <td><?= htmlspecialchars($product['name']) ?></td>
                    <td><?= htmlspecialchars($product['category_name']) ?></td>
                    <td>
                        <?php if ($product['discount_price']): ?>
                            <span style="text-decoration: line-through; color: var(--color-text-light);">
                                <?= formatPrice($product['price']) ?>
                            </span><br>
                            <?= formatPrice($product['discount_price']) ?>
                        <?php else: ?>
                            <?= formatPrice($product['price']) ?>
                        <?php endif; ?>
                    </td>
                    <td><?= $product['stock'] ?></td>
                    <td>
                        <?php if ($product['is_available']): ?>
                            <span class="badge badge-success">موجود</span>
                        <?php else: ?>
                            <span class="badge badge-danger">ناموجود</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="product-edit.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-secondary">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="products.php?delete=<?= $product['id'] ?>" class="btn btn-sm btn-danger" 
                           onclick="return confirmDelete()">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <?php if ($totalPages > 1): ?>
        <div class="pagination" style="margin-top: 20px; display: flex; justify-content: center; gap: 10px;">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?= $i ?>" class="btn <?= $i === $page ? 'btn-primary' : 'btn-secondary' ?> btn-sm">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
