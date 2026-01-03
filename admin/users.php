<?php
/**
 * مدیریت کاربران
 */

require_once '../config/functions.php';

if (!isAdmin()) {
    redirect('login.php');
}

$db = Database::getInstance()->getConnection();

// تغییر وضعیت کاربر
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    $stmt = $db->prepare("UPDATE users SET is_active = NOT is_active WHERE id = ?");
    $stmt->execute([$id]);
    setFlashMessage('وضعیت کاربر با موفقیت تغییر کرد', 'success');
    redirect('users.php');
}

// حذف کاربر
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
    setFlashMessage('کاربر با موفقیت حذف شد', 'success');
    redirect('users.php');
}

// دریافت کاربران
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 15;
$offset = ($page - 1) * $perPage;

$totalUsers = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalPages = ceil($totalUsers / $perPage);

$users = $db->query("SELECT * FROM users ORDER BY created_at DESC LIMIT $perPage OFFSET $offset")->fetchAll();

include 'includes/header.php';
?>

<div class="admin-content-header">
    <h1 class="admin-content-title">مدیریت کاربران</h1>
    <span style="color: var(--color-text-light);"><?= number_format($totalUsers) ?> کاربر</span>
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
                <th>#</th>
                <th>نام</th>
                <th>ایمیل</th>
                <th>تاریخ عضویت</th>
                <th>وضعیت</th>
                <th>عملیات</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= toPersianDate($user['created_at']) ?></td>
                    <td>
                        <?php if ($user['is_active']): ?>
                            <span class="badge badge-success">فعال</span>
                        <?php else: ?>
                            <span class="badge badge-danger">غیرفعال</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="?toggle=<?= $user['id'] ?>" class="btn btn-sm btn-secondary" 
                           title="<?= $user['is_active'] ? 'غیرفعال کردن' : 'فعال کردن' ?>">
                            <i class="fas fa-<?= $user['is_active'] ? 'ban' : 'check' ?>"></i>
                        </a>
                        <a href="?delete=<?= $user['id'] ?>" class="btn btn-sm btn-danger" 
                           onclick="return confirmDelete('آیا از حذف این کاربر مطمئن هستید؟ تمام اطلاعات مرتبط حذف خواهد شد.')">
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
