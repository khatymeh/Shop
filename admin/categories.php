<?php
/**
 * مدیریت دسته‌بندی‌ها
 */

require_once '../config/functions.php';

if (!isAdmin()) {
    redirect('login.php');
}

$db = Database::getInstance()->getConnection();

$errors = [];
$editCategory = null;

// حذف دسته‌بندی
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // بررسی وجود محصول در دسته‌بندی
    $hasProducts = $db->prepare("SELECT COUNT(*) FROM products WHERE category_id = ?");
    $hasProducts->execute([$id]);
    
    if ($hasProducts->fetchColumn() > 0) {
        setFlashMessage('این دسته‌بندی دارای محصول است و قابل حذف نیست', 'error');
    } else {
        $stmt = $db->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        setFlashMessage('دسته‌بندی با موفقیت حذف شد', 'success');
    }
    redirect('categories.php');
}

// ویرایش دسته‌بندی
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $db->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    $editCategory = $stmt->fetch();
}

// پردازش فرم
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    $name = sanitize($_POST['name'] ?? '');
    $slug = sanitize($_POST['slug'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $sortOrder = intval($_POST['sort_order'] ?? 0);
    $isActive = isset($_POST['is_active']) ? 1 : 0;
    
    if (empty($name)) {
        $errors[] = 'نام دسته‌بندی الزامی است';
    }
    
    if (empty($slug)) {
        $slug = preg_replace('/[^a-z0-9\-]/', '-', strtolower($name));
    }
    
    // بررسی تکراری نبودن اسلاگ
    if (empty($errors)) {
        $checkSlug = $db->prepare("SELECT id FROM categories WHERE slug = ? AND id != ?");
        $checkSlug->execute([$slug, $id]);
        if ($checkSlug->fetch()) {
            $errors[] = 'این نامک قبلاً استفاده شده است';
        }
    }
    
    if (empty($errors)) {
        if ($id) {
            $stmt = $db->prepare("UPDATE categories SET name = ?, slug = ?, description = ?, sort_order = ?, is_active = ? WHERE id = ?");
            $stmt->execute([$name, $slug, $description, $sortOrder, $isActive, $id]);
            setFlashMessage('دسته‌بندی با موفقیت ویرایش شد', 'success');
        } else {
            $stmt = $db->prepare("INSERT INTO categories (name, slug, description, sort_order, is_active) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $slug, $description, $sortOrder, $isActive]);
            setFlashMessage('دسته‌بندی با موفقیت افزوده شد', 'success');
        }
        redirect('categories.php');
    }
}

// دریافت دسته‌بندی‌ها
$categories = $db->query("
    SELECT c.*, COUNT(p.id) as product_count 
    FROM categories c 
    LEFT JOIN products p ON c.id = p.category_id 
    GROUP BY c.id 
    ORDER BY c.sort_order ASC
")->fetchAll();

include 'includes/header.php';
?>

<div class="admin-content-header">
    <h1 class="admin-content-title">مدیریت دسته‌بندی‌ها</h1>
</div>

<?php 
$flash = getFlashMessage();
if ($flash): ?>
    <div class="alert alert-<?= $flash['type'] ?>"><?= $flash['message'] ?></div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <ul style="margin: 0; padding-right: 20px;">
            <?php foreach ($errors as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 1fr 350px; gap: 25px;">
    <!-- لیست دسته‌بندی‌ها -->
    <div class="admin-card">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>نام</th>
                    <th>نامک</th>
                    <th>تعداد محصولات</th>
                    <th>ترتیب</th>
                    <th>وضعیت</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><?= htmlspecialchars($category['name']) ?></td>
                        <td style="direction: ltr;"><?= $category['slug'] ?></td>
                        <td><?= $category['product_count'] ?></td>
                        <td><?= $category['sort_order'] ?></td>
                        <td>
                            <?php if ($category['is_active']): ?>
                                <span class="badge badge-success">فعال</span>
                            <?php else: ?>
                                <span class="badge badge-danger">غیرفعال</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="?edit=<?= $category['id'] ?>" class="btn btn-sm btn-secondary">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="?delete=<?= $category['id'] ?>" class="btn btn-sm btn-danger" 
                               onclick="return confirmDelete()">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <!-- فرم افزودن/ویرایش -->
    <div class="admin-card">
        <h3 style="margin-bottom: 20px;"><?= $editCategory ? 'ویرایش دسته‌بندی' : 'افزودن دسته‌بندی جدید' ?></h3>
        
        <form method="POST" action="">
            <input type="hidden" name="id" value="<?= $editCategory['id'] ?? 0 ?>">
            
            <div class="form-group">
                <label class="form-label">نام دسته‌بندی *</label>
                <input type="text" name="name" class="form-input" 
                       value="<?= htmlspecialchars($editCategory['name'] ?? '') ?>" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">نامک (Slug)</label>
                <input type="text" name="slug" class="form-input" 
                       value="<?= htmlspecialchars($editCategory['slug'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label class="form-label">توضیحات</label>
                <textarea name="description" class="form-input" rows="3"><?= htmlspecialchars($editCategory['description'] ?? '') ?></textarea>
            </div>
            
            <div class="form-group">
                <label class="form-label">ترتیب نمایش</label>
                <input type="number" name="sort_order" class="form-input" min="0"
                       value="<?= $editCategory['sort_order'] ?? 0 ?>">
            </div>
            
            <div class="form-group">
                <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1"
                           <?= ($editCategory['is_active'] ?? 1) ? 'checked' : '' ?>>
                    فعال
                </label>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">
                <i class="fas fa-save"></i>
                <?= $editCategory ? 'ذخیره تغییرات' : 'افزودن دسته‌بندی' ?>
            </button>
            
            <?php if ($editCategory): ?>
                <a href="categories.php" class="btn btn-secondary" style="width: 100%; margin-top: 10px;">انصراف</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
