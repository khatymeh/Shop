<?php
/**
 * هدر پنل مدیریت
 */

if (!isAdmin()) {
    redirect('login.php');
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پنل مدیریت - دمنوش گیاهی</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="admin-layout">
        <!-- سایدبار -->
        <aside class="admin-sidebar">
            <div class="admin-sidebar-header">
                <div class="admin-sidebar-logo">
                    <i class="fas fa-leaf" style="color: var(--color-primary);"></i>
                    پنل مدیریت
                </div>
            </div>
            
            <nav class="admin-nav">
                <a href="index.php" class="admin-nav-item <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>">
                    <i class="fas fa-home"></i>
                    داشبورد
                </a>
                <a href="products.php" class="admin-nav-item <?= basename($_SERVER['PHP_SELF']) === 'products.php' ? 'active' : '' ?>">
                    <i class="fas fa-box"></i>
                    محصولات
                </a>
                <a href="categories.php" class="admin-nav-item <?= basename($_SERVER['PHP_SELF']) === 'categories.php' ? 'active' : '' ?>">
                    <i class="fas fa-folder"></i>
                    دسته‌بندی‌ها
                </a>
                <a href="users.php" class="admin-nav-item <?= basename($_SERVER['PHP_SELF']) === 'users.php' ? 'active' : '' ?>">
                    <i class="fas fa-users"></i>
                    کاربران
                </a>
                <a href="comments.php" class="admin-nav-item <?= basename($_SERVER['PHP_SELF']) === 'comments.php' ? 'active' : '' ?>">
                    <i class="fas fa-comments"></i>
                    نظرات
                </a>
                
                <div style="border-top: 1px solid rgba(255,255,255,0.1); margin: 20px 0;"></div>
                
                <a href="../index.php" class="admin-nav-item" target="_blank">
                    <i class="fas fa-external-link-alt"></i>
                    مشاهده سایت
                </a>
                <a href="logout.php" class="admin-nav-item">
                    <i class="fas fa-sign-out-alt"></i>
                    خروج
                </a>
            </nav>
        </aside>
        
        <!-- محتوای اصلی -->
        <main class="admin-main">
            <div class="admin-content">
