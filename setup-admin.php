<?php
/**
 * اسکریپت تنظیم کننده حساب ادمین
 * این فایل برای درج/آپدیت رمز عبور ادمین با هش صحیح است
 */

require_once 'config/database.php';

echo "=== تنظیم حساب ادمین ===\n\n";

$db = Database::getInstance()->getConnection();

// ایجاد یا آپدیت ادمین
$username = 'admin';
$email = 'admin@teashop.ir';
$full_name = 'مدیر سیستم';
$password = 'admin123'; // رمز عبور اصلی

// هش کردن رمز عبور
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

try {
    // ابتدا ببینم ادمین وجود دارد یا نه
    $stmt = $db->prepare("SELECT id FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    
    if ($admin) {
        // آپدیت ادمین موجود
        $stmt = $db->prepare("
            UPDATE admins 
            SET password = ?, email = ?, full_name = ?, is_super_admin = 1, is_active = 1
            WHERE username = ?
        ");
        $stmt->execute([$hashedPassword, $email, $full_name, $username]);
        echo "✓ حساب ادمین آپدیت شد\n";
    } else {
        // درج ادمین جدید
        $stmt = $db->prepare("
            INSERT INTO admins (username, email, full_name, password, is_super_admin, is_active, created_at)
            VALUES (?, ?, ?, ?, 1, 1, NOW())
        ");
        $stmt->execute([$username, $email, $full_name, $hashedPassword]);
        echo "✓ حساب ادمین ایجاد شد\n";
    }
    
    echo "\n📋 اطلاعات ورود:\n";
    echo "نام کاربری: $username\n";
    echo "ایمیل: $email\n";
    echo "رمز عبور: $password\n";
    echo "نام کامل: $full_name\n";
    echo "\n✅ حالا می‌توانید به admin/login.php بروید و وارد شوید.\n";
    
} catch (Exception $e) {
    echo "❌ خطا: " . $e->getMessage() . "\n";
}
?>