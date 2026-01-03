<?php
/**
 * هدر سایت
 * فروشگاه دمنوش‌های گیاهی
 */

require_once __DIR__ . '/../config/functions.php';

$cartCount = getCartCount();
$favCount = getFavoritesCount();
$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>دمنوش‌های گیاهی | فروشگاه آنلاین</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- هدر -->
    <header class="header">
        <div class="container">
            <div class="header-inner">
                <a href="index.php" class="logo">
                    <div class="logo-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <div class="logo-text">دمنوش<span>گیاهی</span></div>
                </a>
                
                <button class="mobile-menu-btn" onclick="toggleMobileMenu()">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                
                <nav class="nav" id="mainNav">
                    <div class="nav-links">
                        <a href="index.php">صفحه اصلی</a>
                        <a href="products.php">محصولات</a>
                        <a href="categories.php">دسته‌بندی‌ها</a>
                        <a href="about.php">درباره ما</a>
                        <a href="contact.php">تماس با ما</a>
                    </div>
                    
                    <div class="nav-icons">
                        <?php if (isLoggedIn()): ?>
                            <a href="favorites.php" class="nav-icon" title="علاقه‌مندی‌ها">
                                <i class="fas fa-heart"></i>
                                <?php if ($favCount > 0): ?>
                                    <span class="badge"><?= $favCount ?></span>
                                <?php endif; ?>
                            </a>
                            <a href="cart.php" class="nav-icon" title="سبد خرید">
                                <i class="fas fa-shopping-cart"></i>
                                <?php if ($cartCount > 0): ?>
                                    <span class="badge"><?= $cartCount ?></span>
                                <?php endif; ?>
                            </a>
                            <a href="profile.php" class="nav-icon" title="پروفایل">
                                <i class="fas fa-user"></i>
                            </a>
                            <a href="logout.php" class="nav-icon" title="خروج">
                                <i class="fas fa-sign-out-alt"></i>
                            </a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-primary btn-sm">ورود / ثبت‌نام</a>
                        <?php endif; ?>
                    </div>
                </nav>
            </div>
        </div>
    </header>
    
    <!-- نمایش پیام flash -->
    <?php
    $flash = getFlashMessage();
    if ($flash): ?>
        <div class="container" style="margin-top: 20px;">
            <div class="alert alert-<?= $flash['type'] ?>">
                <?= $flash['message'] ?>
            </div>
        </div>
    <?php endif; ?>
