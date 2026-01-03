<?php
/**
 * صفحه تماس با ما
 * فروشگاه دمنوش‌های گیاهی
 */

require_once 'config/functions.php';

$errors = [];
$success = '';

// پردازش فرم تماس
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');
    
    if (empty($name)) {
        $errors[] = 'نام الزامی است';
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'ایمیل معتبر وارد کنید';
    }
    
    if (empty($message) || strlen($message) < 20) {
        $errors[] = 'پیام باید حداقل ۲۰ کاراکتر باشد';
    }
    
    if (empty($errors)) {
        // در نسخه واقعی، پیام ذخیره یا ایمیل ارسال می‌شود
        $success = 'پیام شما با موفقیت ارسال شد. به زودی با شما تماس می‌گیریم.';
    }
}

include 'includes/header.php';
?>

<main class="section">
    <div class="container">
        <div class="section-header">
            <h1 class="section-title">تماس با ما</h1>
            <p class="section-desc">سوالی دارید؟ با ما در ارتباط باشید</p>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 50px; margin-top: 40px;">
            <!-- فرم تماس -->
            <div class="auth-card" style="max-width: 100%;">
                <h3 style="font-size: 1.3rem; font-weight: 600; margin-bottom: 25px;">ارسال پیام</h3>
                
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
                        <label class="form-label" for="name">نام و نام خانوادگی</label>
                        <input type="text" id="name" name="name" class="form-input" 
                               placeholder="نام خود را وارد کنید"
                               value="<?= isset($name) ? $name : '' ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="email">ایمیل</label>
                        <input type="email" id="email" name="email" class="form-input" 
                               placeholder="email@example.com"
                               value="<?= isset($email) ? $email : '' ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="subject">موضوع</label>
                        <input type="text" id="subject" name="subject" class="form-input" 
                               placeholder="موضوع پیام"
                               value="<?= isset($subject) ? $subject : '' ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="message">پیام</label>
                        <textarea id="message" name="message" class="form-input" rows="5" 
                                  placeholder="پیام خود را بنویسید..." required><?= isset($message) ? $message : '' ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-paper-plane"></i>
                        ارسال پیام
                    </button>
                </form>
            </div>
            
            <!-- اطلاعات تماس -->
            <div>
                <div style="background: var(--color-white); padding: 35px; border-radius: var(--radius-md); box-shadow: var(--shadow-sm); margin-bottom: 25px;">
                    <h3 style="font-size: 1.3rem; font-weight: 600; margin-bottom: 25px;">اطلاعات تماس</h3>
                    
                    <div style="display: flex; flex-direction: column; gap: 25px;">
                        <div style="display: flex; gap: 15px; align-items: flex-start;">
                            <div style="width: 50px; height: 50px; background: var(--color-secondary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--color-primary); flex-shrink: 0;">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h4 style="font-weight: 600; margin-bottom: 5px;">آدرس</h4>
                                <p style="color: var(--color-text-light);">تهران، خیابان ولیعصر، پلاک ۱۲۳</p>
                            </div>
                        </div>
                        
                        <div style="display: flex; gap: 15px; align-items: flex-start;">
                            <div style="width: 50px; height: 50px; background: var(--color-secondary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--color-primary); flex-shrink: 0;">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <h4 style="font-weight: 600; margin-bottom: 5px;">تلفن</h4>
                                <p style="color: var(--color-text-light); direction: ltr; text-align: right;">021-12345678</p>
                            </div>
                        </div>
                        
                        <div style="display: flex; gap: 15px; align-items: flex-start;">
                            <div style="width: 50px; height: 50px; background: var(--color-secondary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--color-primary); flex-shrink: 0;">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h4 style="font-weight: 600; margin-bottom: 5px;">ایمیل</h4>
                                <p style="color: var(--color-text-light);">info@herbaltea.ir</p>
                            </div>
                        </div>
                        
                        <div style="display: flex; gap: 15px; align-items: flex-start;">
                            <div style="width: 50px; height: 50px; background: var(--color-secondary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--color-primary); flex-shrink: 0;">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div>
                                <h4 style="font-weight: 600; margin-bottom: 5px;">ساعات کاری</h4>
                                <p style="color: var(--color-text-light);">شنبه تا پنج‌شنبه: ۹ صبح تا ۶ عصر</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- شبکه‌های اجتماعی -->
                <div style="background: var(--color-white); padding: 35px; border-radius: var(--radius-md); box-shadow: var(--shadow-sm);">
                    <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 20px;">ما را در شبکه‌های اجتماعی دنبال کنید</h3>
                    <div style="display: flex; gap: 15px;">
                        <a href="#" style="width: 50px; height: 50px; background: var(--color-secondary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--color-text); transition: var(--transition);" 
                           onmouseover="this.style.background='var(--color-primary)'; this.style.color='white';" 
                           onmouseout="this.style.background='var(--color-secondary)'; this.style.color='var(--color-text)';">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" style="width: 50px; height: 50px; background: var(--color-secondary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--color-text); transition: var(--transition);"
                           onmouseover="this.style.background='var(--color-primary)'; this.style.color='white';" 
                           onmouseout="this.style.background='var(--color-secondary)'; this.style.color='var(--color-text)';">
                            <i class="fab fa-telegram"></i>
                        </a>
                        <a href="#" style="width: 50px; height: 50px; background: var(--color-secondary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--color-text); transition: var(--transition);"
                           onmouseover="this.style.background='var(--color-primary)'; this.style.color='white';" 
                           onmouseout="this.style.background='var(--color-secondary)'; this.style.color='var(--color-text)';">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
