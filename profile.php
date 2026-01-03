<?php
/**
 * صفحه پروفایل کاربر
 * فروشگاه دمنوش‌های گیاهی
 */

require_once 'config/functions.php';

// بررسی ورود کاربر
if (!isLoggedIn()) {
    $_SESSION['redirect_after_login'] = 'profile.php';
    redirect('login.php');
}

$user = getCurrentUser();
$errors = [];
$success = '';

// پردازش فرم ویرایش پروفایل
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = sanitize($_POST['first_name'] ?? '');
    $lastName = sanitize($_POST['last_name'] ?? '');
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    // اعتبارسنجی
    if (empty($firstName)) {
        $errors[] = 'نام الزامی است';
    }
    
    if (empty($lastName)) {
        $errors[] = 'نام خانوادگی الزامی است';
    }
    
    // اگر کاربر می‌خواهد رمز را تغییر دهد
    $updatePassword = false;
    if (!empty($newPassword)) {
        if (empty($currentPassword)) {
            $errors[] = 'رمز عبور فعلی الزامی است';
        } elseif (!password_verify($currentPassword, $user['password'])) {
            $errors[] = 'رمز عبور فعلی اشتباه است';
        }
        
        if (strlen($newPassword) < 6) {
            $errors[] = 'رمز عبور جدید باید حداقل ۶ کاراکتر باشد';
        }
        
        if ($newPassword !== $confirmPassword) {
            $errors[] = 'رمز عبور جدید و تکرار آن مطابقت ندارند';
        }
        
        $updatePassword = true;
    }
    
    // به‌روزرسانی پروفایل
    if (empty($errors)) {
        $db = Database::getInstance()->getConnection();
        
        if ($updatePassword) {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = $db->prepare("UPDATE users SET first_name = ?, last_name = ?, password = ? WHERE id = ?");
            $result = $stmt->execute([$firstName, $lastName, $hashedPassword, $user['id']]);
        } else {
            $stmt = $db->prepare("UPDATE users SET first_name = ?, last_name = ? WHERE id = ?");
            $result = $stmt->execute([$firstName, $lastName, $user['id']]);
        }
        
        if ($result) {
            $_SESSION['user_name'] = $firstName . ' ' . $lastName;
            $success = 'پروفایل با موفقیت به‌روزرسانی شد';
            $user = getCurrentUser(); // دریافت مجدد اطلاعات
        } else {
            $errors[] = 'خطا در به‌روزرسانی پروفایل';
        }
    }
}

include 'includes/header.php';
?>

<main class="section">
    <div class="container">
        <div class="auth-card" style="max-width: 600px; margin: 0 auto;">
            <div class="auth-header">
                <h1 class="auth-title">پروفایل من</h1>
                <p class="auth-subtitle">اطلاعات حساب کاربری خود را مدیریت کنید</p>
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
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label" for="email">ایمیل (غیرقابل تغییر)</label>
                    <input type="email" id="email" class="form-input" 
                           value="<?= $user['email'] ?>" disabled 
                           style="background: var(--color-secondary);">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="first_name">نام</label>
                    <input type="text" id="first_name" name="first_name" class="form-input" 
                           value="<?= $user['first_name'] ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="last_name">نام خانوادگی</label>
                    <input type="text" id="last_name" name="last_name" class="form-input" 
                           value="<?= $user['last_name'] ?>" required>
                </div>
                
                <hr style="margin: 30px 0; border: none; border-top: 1px solid var(--color-border);">
                
                <h3 style="margin-bottom: 20px; font-size: 1.1rem;">تغییر رمز عبور (اختیاری)</h3>
                
                <div class="form-group">
                    <label class="form-label" for="current_password">رمز عبور فعلی</label>
                    <input type="password" id="current_password" name="current_password" class="form-input" 
                           placeholder="در صورت تمایل به تغییر وارد کنید">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="new_password">رمز عبور جدید</label>
                    <input type="password" id="new_password" name="new_password" class="form-input" 
                           placeholder="حداقل ۶ کاراکتر">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="confirm_password">تکرار رمز عبور جدید</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-input" 
                           placeholder="رمز عبور جدید را تکرار کنید">
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="fas fa-save"></i>
                    ذخیره تغییرات
                </button>
            </form>
            
            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--color-border);">
                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <a href="favorites.php" class="btn btn-secondary" style="flex: 1;">
                        <i class="fas fa-heart"></i>
                        علاقه‌مندی‌ها
                    </a>
                    <a href="cart.php" class="btn btn-secondary" style="flex: 1;">
                        <i class="fas fa-shopping-cart"></i>
                        سبد خرید
                    </a>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
