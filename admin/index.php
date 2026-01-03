<?php
/**
 * داشبورد پنل مدیریت
 * فروشگاه دمنوش‌های گیاهی
 */

require_once '../config/functions.php';

// بررسی ورود ادمین
if (!isAdmin()) {
    redirect('login.php');
}

$db = Database::getInstance()->getConnection();

// آمار کلی
$usersCount = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
$productsCount = $db->query("SELECT COUNT(*) FROM products")->fetchColumn();
$categoriesCount = $db->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$pendingComments = $db->query("SELECT COUNT(*) FROM comments WHERE is_approved = 0")->fetchColumn();

// جدیدترین کاربران
$latestUsers = $db->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll();

// جدیدترین نظرات
$latestComments = $db->query("
    SELECT c.*, u.first_name, u.last_name, p.name as product_name 
    FROM comments c 
    LEFT JOIN users u ON c.user_id = u.id 
    LEFT JOIN products p ON c.product_id = p.id 
    ORDER BY c.created_at DESC 
    LIMIT 5
")->fetchAll();

include 'includes/header.php';
?>

<div class="admin-content-header">
    <h1 class="admin-content-title">داشبورد</h1>
    <p>خوش آمدید، <?= $_SESSION['admin_name'] ?? 'مدیر' ?></p>
</div>

<!-- کارت‌های آمار -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: #4a7c59;">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-info">
            <div class="stat-number"><?= number_format($usersCount) ?></div>
            <div class="stat-label">کاربران</div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: #d4a373;">
            <i class="fas fa-box"></i>
        </div>
        <div class="stat-info">
            <div class="stat-number"><?= number_format($productsCount) ?></div>
            <div class="stat-label">محصولات</div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: #8b5cf6;">
            <i class="fas fa-folder"></i>
        </div>
        <div class="stat-info">
            <div class="stat-number"><?= number_format($categoriesCount) ?></div>
            <div class="stat-label">دسته‌بندی‌ها</div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: #ef4444;">
            <i class="fas fa-comments"></i>
        </div>
        <div class="stat-info">
            <div class="stat-number"><?= number_format($pendingComments) ?></div>
            <div class="stat-label">نظرات در انتظار</div>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-top: 30px;">
    <!-- جدیدترین کاربران -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>جدیدترین کاربران</h3>
            <a href="users.php" class="btn btn-sm btn-secondary">مشاهده همه</a>
        </div>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>نام</th>
                    <th>ایمیل</th>
                    <th>تاریخ عضویت</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($latestUsers as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= toPersianDate($user['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <!-- جدیدترین نظرات -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>جدیدترین نظرات</h3>
            <a href="comments.php" class="btn btn-sm btn-secondary">مشاهده همه</a>
        </div>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>کاربر</th>
                    <th>محصول</th>
                    <th>وضعیت</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($latestComments as $comment): ?>
                    <tr>
                        <td><?= htmlspecialchars($comment['first_name'] . ' ' . $comment['last_name']) ?></td>
                        <td><?= htmlspecialchars($comment['product_name']) ?></td>
                        <td>
                            <?php if ($comment['is_approved']): ?>
                                <span class="badge badge-success">تأیید شده</span>
                            <?php else: ?>
                                <span class="badge badge-warning">در انتظار</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
