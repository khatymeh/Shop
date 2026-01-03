<?php
/**
 * توابع کمکی عمومی
 * فروشگاه دمنوش‌های گیاهی
 */

// شروع session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// وارد کردن فایل دیتابیس
require_once __DIR__ . '/database.php';

/**
 * پاکسازی ورودی کاربر
 */
function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

/**
 * ریدایرکت به صفحه دیگر
 */
function redirect($url) {
    header("Location: $url");
    exit;
}

/**
 * بررسی ورود کاربر
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * بررسی ورود ادمین
 */
function isAdmin() {
    return isset($_SESSION['admin_id']);
}

/**
 * دریافت اطلاعات کاربر فعلی
 */
function getCurrentUser() {
    if (!isLoggedIn()) return null;
    
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

/**
 * فرمت قیمت به تومان
 */
function formatPrice($price) {
    return number_format($price) . ' تومان';
}

/**
 * تبدیل تاریخ به شمسی
 */
function toPersianDate($date) {
    $timestamp = strtotime($date);
    $months = ['فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند'];
    
    // تبدیل ساده (برای دقت بیشتر از کتابخانه jdf استفاده کنید)
    $year = date('Y', $timestamp) - 621;
    $month = date('n', $timestamp);
    $day = date('j', $timestamp);
    
    return $day . ' ' . $months[$month - 1] . ' ' . $year;
}

/**
 * دریافت تعداد آیتم‌های سبد خرید
 */
function getCartCount() {
    if (!isLoggedIn()) return 0;
    
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT SUM(quantity) as total FROM cart WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $result = $stmt->fetch();
    return $result['total'] ?? 0;
}

/**
 * دریافت تعداد علاقه‌مندی‌ها
 */
function getFavoritesCount() {
    if (!isLoggedIn()) return 0;
    
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM favorites WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $result = $stmt->fetch();
    return $result['total'] ?? 0;
}

/**
 * بررسی علاقه‌مندی محصول
 */
function isFavorite($productId) {
    if (!isLoggedIn()) return false;
    
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT id FROM favorites WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$_SESSION['user_id'], $productId]);
    return $stmt->fetch() !== false;
}

/**
 * نمایش پیام خطا
 */
function showError($message) {
    return '<div class="alert alert-error">' . $message . '</div>';
}

/**
 * نمایش پیام موفقیت
 */
function showSuccess($message) {
    return '<div class="alert alert-success">' . $message . '</div>';
}

/**
 * دریافت پیام‌های flash
 */
function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}

/**
 * تنظیم پیام flash
 */
function setFlashMessage($message, $type = 'success') {
    $_SESSION['flash_message'] = [
        'message' => $message,
        'type' => $type
    ];
}
