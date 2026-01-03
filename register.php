<?php
/**
 * صفحه ثبت‌نام کاربران
 * فروشگاه دمنوش‌های گیاهی
 */

require_once 'config/functions.php';

// اگر کاربر لاگین است، ریدایرکت کن
if (isLoggedIn()) {
    redirect('index.php');
}

$errors = [];
$success = '';

// پردازش فرم ثبت‌نام
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = sanitize($_POST['first_name'] ?? '');
    $lastName = sanitize($_POST['last_name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    // اعتبارسنجی
    if (empty($firstName)) {
        $errors[] = 'نام الزامی است';
    }
    
    if (empty($lastName)) {
        $errors[] = 'نام خانوادگی الزامی است';
    }
    
    if (empty($email)) {
        $errors[] = 'ایمیل الزامی است';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'فرمت ایمیل نامعتبر است';
    }
    
    if (empty($password)) {
        $errors[] = 'رمز عبور الزامی است';
    } elseif (strlen($password) < 6) {
        $errors[] = 'رمز عبور باید حداقل ۶ کاراکتر باشد';
    }
    
    if ($password !== $confirmPassword) {
        $errors[] = 'رمز عبور و تکرار آن مطابقت ندارند';
    }
    
    // بررسی تکراری نبودن ایمیل
    if (empty($errors)) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            $errors[] = 'این ایمیل قبلاً ثبت شده است';
        }
    }
    
    // ثبت کاربر
    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $db->prepare("INSERT INTO users (first_name, last_name, email, password) VALUES (?, ?, ?, ?)");
        
        if ($stmt->execute([$firstName, $lastName, $email, $hashedPassword])) {
            setFlashMessage('ثبت‌نام با موفقیت انجام شد. اکنون وارد شوید.', 'success');
            redirect('login.php');
        } else {
            $errors[] = 'خطا در ثبت‌نام. لطفاً دوباره تلاش کنید.';
        }
    }
}

include 'includes/header.php';
?>

<main class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1 class="auth-title">ثبت‌نام</h1>
            <p class="auth-subtitle">حساب کاربری جدید بسازید</p>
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
                <label class="form-label" for="first_name">نام</label>
                <input type="text" id="first_name" name="first_name" class="form-input" 
                       placeholder="نام خود را وارد کنید" 
                       value="<?= isset($firstName) ? $firstName : '' ?>" required>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="last_name">نام خانوادگی</label>
                <input type="text" id="last_name" name="last_name" class="form-input" 
                       placeholder="نام خانوادگی خود را وارد کنید" 
                       value="<?= isset($lastName) ? $lastName : '' ?>" required>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="email">ایمیل</label>
                <input type="email" id="email" name="email" class="form-input" 
                       placeholder="email@example.com" 
                       value="<?= isset($email) ? $email : '' ?>" required>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="password">رمز عبور</label>
                <input type="password" id="password" name="password" class="form-input" 
                       placeholder="حداقل ۶ کاراکتر" required>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="confirm_password">تکرار رمز عبور</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-input" 
                       placeholder="رمز عبور را تکرار کنید" required>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">
                <i class="fas fa-user-plus"></i>
                ثبت‌نام
            </button>
        </form>
        
        <div class="auth-footer">
            <p>قبلاً ثبت‌نام کرده‌اید؟ <a href="login.php">وارد شوید</a></p>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
