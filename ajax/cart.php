<?php
/**
 * API سبد خرید (AJAX)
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
$action = sanitize($_POST['action'] ?? '');
$productId = intval($_POST['product_id'] ?? 0);

if (!$productId) {
    echo json_encode(['success' => false, 'message' => 'شناسه محصول نامعتبر است']);
    exit;
}

// بررسی وجود محصول
$productStmt = $db->prepare("SELECT * FROM products WHERE id = ? AND is_available = 1");
$productStmt->execute([$productId]);
$product = $productStmt->fetch();

if (!$product) {
    echo json_encode(['success' => false, 'message' => 'محصول یافت نشد یا ناموجود است']);
    exit;
}

switch ($action) {
    case 'add':
        // بررسی موجود بودن در سبد
        $checkStmt = $db->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
        $checkStmt->execute([$userId, $productId]);
        $existing = $checkStmt->fetch();
        
        if ($existing) {
            // افزایش تعداد
            if ($existing['quantity'] < $product['stock']) {
                $updateStmt = $db->prepare("UPDATE cart SET quantity = quantity + 1 WHERE id = ?");
                $updateStmt->execute([$existing['id']]);
            } else {
                echo json_encode(['success' => false, 'message' => 'موجودی کافی نیست']);
                exit;
            }
        } else {
            // افزودن جدید
            if ($product['stock'] > 0) {
                $insertStmt = $db->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)");
                $insertStmt->execute([$userId, $productId]);
            } else {
                echo json_encode(['success' => false, 'message' => 'محصول ناموجود است']);
                exit;
            }
        }
        
        echo json_encode([
            'success' => true, 
            'message' => 'به سبد خرید اضافه شد',
            'cartCount' => getCartCount()
        ]);
        break;
        
    case 'increase':
        $checkStmt = $db->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
        $checkStmt->execute([$userId, $productId]);
        $existing = $checkStmt->fetch();
        
        if ($existing && $existing['quantity'] < $product['stock']) {
            $updateStmt = $db->prepare("UPDATE cart SET quantity = quantity + 1 WHERE id = ?");
            $updateStmt->execute([$existing['id']]);
            echo json_encode(['success' => true, 'message' => 'تعداد افزایش یافت']);
        } else {
            echo json_encode(['success' => false, 'message' => 'موجودی کافی نیست']);
        }
        break;
        
    case 'decrease':
        $checkStmt = $db->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
        $checkStmt->execute([$userId, $productId]);
        $existing = $checkStmt->fetch();
        
        if ($existing) {
            if ($existing['quantity'] > 1) {
                $updateStmt = $db->prepare("UPDATE cart SET quantity = quantity - 1 WHERE id = ?");
                $updateStmt->execute([$existing['id']]);
            } else {
                $deleteStmt = $db->prepare("DELETE FROM cart WHERE id = ?");
                $deleteStmt->execute([$existing['id']]);
            }
            echo json_encode(['success' => true, 'message' => 'تعداد کاهش یافت']);
        } else {
            echo json_encode(['success' => false, 'message' => 'آیتم در سبد خرید یافت نشد']);
        }
        break;
        
    case 'remove':
        $deleteStmt = $db->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
        $deleteStmt->execute([$userId, $productId]);
        echo json_encode([
            'success' => true, 
            'message' => 'از سبد خرید حذف شد',
            'cartCount' => getCartCount()
        ]);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'عملیات نامعتبر']);
}
