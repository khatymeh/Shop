<?php
/**
 * مدیریت نظرات
 */

require_once '../config/functions.php';

if (!isAdmin()) {
    redirect('login.php');
}

$db = Database::getInstance()->getConnection();

// تأیید نظر
if (isset($_GET['approve'])) {
    $id = intval($_GET['approve']);
    $stmt = $db->prepare("UPDATE comments SET is_approved = 1 WHERE id = ?");
    $stmt->execute([$id]);
    setFlashMessage('نظر با موفقیت تأیید شد', 'success');
    redirect('comments.php');
}

// رد نظر
if (isset($_GET['reject'])) {
    $id = intval($_GET['reject']);
    $stmt = $db->prepare("UPDATE comments SET is_approved = 0 WHERE id = ?");
    $stmt->execute([$id]);
    setFlashMessage('نظر رد شد', 'success');
    redirect('comments.php');
}

// حذف نظر
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $db->prepare("DELETE FROM comments WHERE id = ?");
    $stmt->execute([$id]);
    setFlashMessage('نظر با موفقیت حذف شد', 'success');
    redirect('comments.php');
}

// فیلتر
$filter = sanitize($_GET['filter'] ?? 'all');

$where = "";
if ($filter === 'pending') {
    $where = "WHERE c.is_approved = 0";
} elseif ($filter === 'approved') {
    $where = "WHERE c.is_approved = 1";
}

// دریافت نظرات
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 15;
$offset = ($page - 1) * $perPage;

$countSql = "SELECT COUNT(*) FROM comments c $where";
$totalComments = $db->query($countSql)->fetchColumn();
$totalPages = ceil($totalComments / $perPage);

$comments = $db->query("
    SELECT c.*, u.first_name, u.last_name, p.name as product_name, p.slug as product_slug
    FROM comments c 
    LEFT JOIN users u ON c.user_id = u.id 
    LEFT JOIN products p ON c.product_id = p.id 
    $where
    ORDER BY c.created_at DESC 
    LIMIT $perPage OFFSET $offset
")->fetchAll();

include 'includes/header.php';
?>

<div class="admin-content-header">
    <h1 class="admin-content-title">مدیریت نظرات</h1>
</div>

<?php 
$flash = getFlashMessage();
if ($flash): ?>
    <div class="alert alert-<?= $flash['type'] ?>"><?= $flash['message'] ?></div>
<?php endif; ?>

<!-- فیلترها -->
<div style="margin-bottom: 20px; display: flex; gap: 10px;">
    <a href="?filter=all" class="btn <?= $filter === 'all' ? 'btn-primary' : 'btn-secondary' ?> btn-sm">همه</a>
    <a href="?filter=pending" class="btn <?= $filter === 'pending' ? 'btn-primary' : 'btn-secondary' ?> btn-sm">در انتظار تأیید</a>
    <a href="?filter=approved" class="btn <?= $filter === 'approved' ? 'btn-primary' : 'btn-secondary' ?> btn-sm">تأیید شده</a>
</div>

<div class="admin-card">
    <?php if (!empty($comments)): ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>کاربر</th>
                    <th>محصول</th>
                    <th>نظر</th>
                    <th>تاریخ</th>
                    <th>وضعیت</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($comments as $comment): ?>
                    <tr>
                        <td><?= htmlspecialchars($comment['first_name'] . ' ' . $comment['last_name']) ?></td>
                        <td>
                            <a href="../product.php?slug=<?= $comment['product_slug'] ?>" target="_blank">
                                <?= htmlspecialchars($comment['product_name']) ?>
                            </a>
                        </td>
                        <td style="max-width: 300px;">
                            <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" 
                                 title="<?= htmlspecialchars($comment['content']) ?>">
                                <?= htmlspecialchars(mb_substr($comment['content'], 0, 80)) ?>...
                            </div>
                        </td>
                        <td><?= toPersianDate($comment['created_at']) ?></td>
                        <td>
                            <?php if ($comment['is_approved']): ?>
                                <span class="badge badge-success">تأیید شده</span>
                            <?php else: ?>
                                <span class="badge badge-warning">در انتظار</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!$comment['is_approved']): ?>
                                <a href="?approve=<?= $comment['id'] ?>&filter=<?= $filter ?>" class="btn btn-sm btn-success" title="تأیید">
                                    <i class="fas fa-check"></i>
                                </a>
                            <?php else: ?>
                                <a href="?reject=<?= $comment['id'] ?>&filter=<?= $filter ?>" class="btn btn-sm btn-warning" title="رد">
                                    <i class="fas fa-times"></i>
                                </a>
                            <?php endif; ?>
                            <a href="?delete=<?= $comment['id'] ?>&filter=<?= $filter ?>" class="btn btn-sm btn-danger" 
                               onclick="return confirmDelete()" title="حذف">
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
                    <a href="?page=<?= $i ?>&filter=<?= $filter ?>" class="btn <?= $i === $page ? 'btn-primary' : 'btn-secondary' ?> btn-sm">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-comments"></i></div>
            <h3 class="empty-title">نظری یافت نشد</h3>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
