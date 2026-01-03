<?php
/**
 * افزودن/ویرایش محصول
 */

require_once '../config/functions.php';

if (!isAdmin()) {
    redirect('login.php');
}

$db = Database::getInstance()->getConnection();

$id = intval($_GET['id'] ?? 0);
$product = null;
$errors = [];

// ویرایش محصول
if ($id) {
    $stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    
    if (!$product) {
        redirect('products.php');
    }
}

// دریافت دسته‌بندی‌ها
$categories = $db->query("SELECT * FROM categories WHERE is_active = 1 ORDER BY name ASC")->fetchAll();

// پردازش فرم
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $slug = sanitize($_POST['slug'] ?? '');
    $categoryId = intval($_POST['category_id'] ?? 0);
    $description = sanitize($_POST['description'] ?? '');
    $shortDescription = sanitize($_POST['short_description'] ?? '');
    $price = intval($_POST['price'] ?? 0);
    $discountPrice = intval($_POST['discount_price'] ?? 0) ?: null;
    $stock = intval($_POST['stock'] ?? 0);
    $isAvailable = isset($_POST['is_available']) ? 1 : 0;
    $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
    $image = sanitize($_POST['image'] ?? '');
    
    // اعتبارسنجی
    if (empty($name)) {
        $errors[] = 'نام محصول الزامی است';
    }
    
    if (empty($slug)) {
        $slug = preg_replace('/[^a-z0-9\-]/', '-', strtolower($name));
    }
    
    if ($categoryId <= 0) {
        $errors[] = 'دسته‌بندی الزامی است';
    }
    
    if ($price <= 0) {
        $errors[] = 'قیمت باید بیشتر از صفر باشد';
    }
    
    // بررسی تکراری نبودن اسلاگ
    if (empty($errors)) {
        $checkSlug = $db->prepare("SELECT id FROM products WHERE slug = ? AND id != ?");
        $checkSlug->execute([$slug, $id]);
        if ($checkSlug->fetch()) {
            $errors[] = 'این نامک قبلاً استفاده شده است';
        }
    }
    
    if (empty($errors)) {
        if ($id) {
            // ویرایش
            $stmt = $db->prepare("
                UPDATE products SET 
                    category_id = ?, name = ?, slug = ?, description = ?, short_description = ?,
                    price = ?, discount_price = ?, image = ?, stock = ?, is_available = ?, is_featured = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $categoryId, $name, $slug, $description, $shortDescription,
                $price, $discountPrice, $image, $stock, $isAvailable, $isFeatured,
                $id
            ]);
            setFlashMessage('محصول با موفقیت ویرایش شد', 'success');
        } else {
            // افزودن
            $stmt = $db->prepare("
                INSERT INTO products (category_id, name, slug, description, short_description, price, discount_price, image, stock, is_available, is_featured)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $categoryId, $name, $slug, $description, $shortDescription,
                $price, $discountPrice, $image, $stock, $isAvailable, $isFeatured
            ]);
            setFlashMessage('محصول با موفقیت افزوده شد', 'success');
        }
        redirect('products.php');
    }
}

include 'includes/header.php';
?>

<div class="admin-content-header">
    <h1 class="admin-content-title"><?= $id ? 'ویرایش محصول' : 'افزودن محصول جدید' ?></h1>
    <a href="products.php" class="btn btn-secondary">
        <i class="fas fa-arrow-right"></i>
        بازگشت
    </a>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <ul style="margin: 0; padding-right: 20px;">
            <?php foreach ($errors as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="admin-card">
    <form method="POST" action="">
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
            <div>
                <div class="form-group">
                    <label class="form-label">نام محصول *</label>
                    <input type="text" name="name" class="form-input" 
                           value="<?= htmlspecialchars($product['name'] ?? $_POST['name'] ?? '') ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">نامک (Slug)</label>
                    <input type="text" name="slug" class="form-input" 
                           value="<?= htmlspecialchars($product['slug'] ?? $_POST['slug'] ?? '') ?>"
                           placeholder="در صورت خالی بودن، از نام محصول ساخته می‌شود">
                </div>
                
                <div class="form-group">
                    <label class="form-label">دسته‌بندی *</label>
                    <select name="category_id" class="form-input" required>
                        <option value="">انتخاب کنید</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id'] ?>" 
                                    <?= ($product['category_id'] ?? $_POST['category_id'] ?? 0) == $category['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($category['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">توضیح کوتاه</label>
                    <textarea name="short_description" class="form-input" rows="3"><?= htmlspecialchars($product['short_description'] ?? $_POST['short_description'] ?? '') ?></textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label">توضیحات کامل</label>
                    <textarea name="description" class="form-input" rows="6"><?= htmlspecialchars($product['description'] ?? $_POST['description'] ?? '') ?></textarea>
                </div>
            </div>
            
            <div>
                <div class="form-group">
                    <label class="form-label">لینک تصویر</label>
                    <input type="url" name="image" class="form-input" 
                           value="<?= htmlspecialchars($product['image'] ?? $_POST['image'] ?? '') ?>"
                           placeholder="https://example.com/image.jpg">
                </div>
                
                <div class="form-group">
                    <label class="form-label">قیمت (تومان) *</label>
                    <input type="number" name="price" class="form-input" min="0"
                           value="<?= $product['price'] ?? $_POST['price'] ?? '' ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">قیمت با تخفیف (تومان)</label>
                    <input type="number" name="discount_price" class="form-input" min="0"
                           value="<?= $product['discount_price'] ?? $_POST['discount_price'] ?? '' ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label">موجودی</label>
                    <input type="number" name="stock" class="form-input" min="0"
                           value="<?= $product['stock'] ?? $_POST['stock'] ?? 0 ?>">
                </div>
                
                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                        <input type="checkbox" name="is_available" value="1"
                               <?= ($product['is_available'] ?? 1) ? 'checked' : '' ?>>
                        موجود در انبار
                    </label>
                </div>
                
                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                        <input type="checkbox" name="is_featured" value="1"
                               <?= ($product['is_featured'] ?? 0) ? 'checked' : '' ?>>
                        محصول ویژه
                    </label>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 20px;">
                    <i class="fas fa-save"></i>
                    <?= $id ? 'ذخیره تغییرات' : 'افزودن محصول' ?>
                </button>
            </div>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
