<?php
/**
 * API نظرات (AJAX)
 * فروشگاه دمنوش‌های گیاهی
 */

require_once '../config/functions.php';

header('Content-Type: application/json; charset=utf-8');

// بررسی ورود کاربر
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'login_required']);
    exit;
}

$db = Database::getInstance()->getConnection();
$userId = $_SESSION['user_id'];
$productId = intval($_POST['product_id'] ?? 0);
$content = sanitize($_POST['content'] ?? '');

if (!$productId) {
    echo json_encode(['success' => false, 'message' => 'شناسه محصول نامعتبر است']);
    exit;
}

if (empty($content) || strlen($content) < 10) {
    echo json_encode(['success' => false, 'message' => 'متن نظر باید حداقل ۱۰ کاراکتر باشد']);
    exit;
}

// بررسی وجود محصول
$productStmt = $db->prepare("SELECT id FROM products WHERE id = ?");
$productStmt->execute([$productId]);

if (!$productStmt->fetch()) {
    echo json_encode(['success' => false, 'message' => 'محصول یافت نشد']);
    exit;
}

// ثبت نظر
$insertStmt = $db->prepare("INSERT INTO comments (user_id, product_id, content, is_approved) VALUES (?, ?, ?, 0)");

if ($insertStmt->execute([$userId, $productId, $content])) {
    echo json_encode([
        'success' => true,
        'message' => 'نظر شما ثبت شد و پس از تأیید نمایش داده می‌شود'
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'خطا در ثبت نظر']);
}
