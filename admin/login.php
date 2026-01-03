<?php
/**
 * صفحه ورود ادمین
 * فروشگاه دمنوش‌های گیاهی
 */

require_once '../config/functions.php';

// اگر ادمین لاگین است
if (isAdmin()) {
    redirect('index.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username)) {
        $errors[] = 'نام کاربری الزامی است';
    }
    
    if (empty($password)) {
        $errors[] = 'رمز عبور الزامی است';
    }
    
    if (empty($errors)) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM admins WHERE username = ? OR email = ?");
        $stmt->execute([$username, $username]);
        $admin = $stmt->fetch();
        
        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            $_SESSION['is_super_admin'] = $admin['is_super_admin'];
            
            redirect('index.php');
        } else {
            $errors[] = 'نام کاربری یا رمز عبور اشتباه است';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ورود به پنل مدیریت</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="background: var(--color-secondary);">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div style="width: 70px; height: 70px; background: var(--color-primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: white; font-size: 28px;">
                    <i class="fas fa-user-shield"></i>
                </div>
                <h1 class="auth-title">پنل مدیریت</h1>
                <p class="auth-subtitle">وارد حساب مدیریتی خود شوید</p>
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
                    <label class="form-label" for="username">نام کاربری یا ایمیل</label>
                    <input type="text" id="username" name="username" class="form-input" 
                           placeholder="نام کاربری یا ایمیل" 
                           value="<?= isset($username) ? $username : '' ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="password">رمز عبور</label>
                    <input type="password" id="password" name="password" class="form-input" 
                           placeholder="رمز عبور" required>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="fas fa-sign-in-alt"></i>
                    ورود
                </button>
            </form>
            
            <div class="auth-footer">
                <a href="../index.php"><i class="fas fa-arrow-right"></i> بازگشت به سایت</a>
            </div>
        </div>
    </div>
</body>
</html>
