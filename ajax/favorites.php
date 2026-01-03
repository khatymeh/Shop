<?php
/**
 * API علاقه‌مندی‌ها (AJAX)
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

if (!$productId) {
    echo json_encode(['success' => false, 'message' => 'شناسه محصول نامعتبر است']);
    exit;
}

// بررسی وجود محصول
$productStmt = $db->prepare("SELECT id FROM products WHERE id = ?");
$productStmt->execute([$productId]);

if (!$productStmt->fetch()) {
    echo json_encode(['success' => false, 'message' => 'محصول یافت نشد']);
    exit;
}

// بررسی علاقه‌مندی قبلی
$checkStmt = $db->prepare("SELECT id FROM favorites WHERE user_id = ? AND product_id = ?");
$checkStmt->execute([$userId, $productId]);
$existing = $checkStmt->fetch();

if ($existing) {
    // حذف از علاقه‌مندی‌ها
    $deleteStmt = $db->prepare("DELETE FROM favorites WHERE id = ?");
    $deleteStmt->execute([$existing['id']]);
    
    echo json_encode([
        'success' => true,
        'message' => 'از علاقه‌مندی‌ها حذف شد',
        'action' => 'removed',
        'favoritesCount' => getFavoritesCount()
    ]);
} else {
    // افزودن به علاقه‌مندی‌ها
    $insertStmt = $db->prepare("INSERT INTO favorites (user_id, product_id) VALUES (?, ?)");
    $insertStmt->execute([$userId, $productId]);
    
    echo json_encode([
        'success' => true,
        'message' => 'به علاقه‌مندی‌ها اضافه شد',
        'action' => 'added',
        'favoritesCount' => getFavoritesCount()
    ]);
}
