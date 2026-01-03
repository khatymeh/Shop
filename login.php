<?php
/**
 * صفحه ورود کاربران
 * فروشگاه دمنوش‌های گیاهی
 */

require_once 'config/functions.php';

// اگر کاربر لاگین است، ریدایرکت کن
if (isLoggedIn()) {
    redirect('index.php');
}

$errors = [];

// پردازش فرم ورود
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // اعتبارسنجی
    if (empty($email)) {
        $errors[] = 'ایمیل الزامی است';
    }
    
    if (empty($password)) {
        $errors[] = 'رمز عبور الزامی است';
    }
    
    // بررسی کاربر
    if (empty($errors)) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ? AND is_active = 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            // ورود موفق
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
            
            setFlashMessage('خوش آمدید ' . $user['first_name'] . '!', 'success');
            
            // ریدایرکت به صفحه قبلی یا صفحه اصلی
            $redirect = $_SESSION['redirect_after_login'] ?? 'index.php';
            unset($_SESSION['redirect_after_login']);
            redirect($redirect);
        } else {
            $errors[] = 'ایمیل یا رمز عبور اشتباه است';
        }
    }
}

include 'includes/header.php';
?>

<main class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1 class="auth-title">ورود به حساب</h1>
            <p class="auth-subtitle">به فروشگاه دمنوش‌های گیاهی خوش آمدید</p>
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
        
        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label" for="email">ایمیل</label>
                <input type="email" id="email" name="email" class="form-input" 
                       placeholder="email@example.com" 
                       value="<?= isset($email) ? $email : '' ?>" required>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="password">رمز عبور</label>
                <input type="password" id="password" name="password" class="form-input" 
                       placeholder="رمز عبور خود را وارد کنید" required>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">
                <i class="fas fa-sign-in-alt"></i>
                ورود
            </button>
        </form>
        
        <div class="auth-footer">
            <p>حساب کاربری ندارید؟ <a href="register.php">ثبت‌نام کنید</a></p>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
