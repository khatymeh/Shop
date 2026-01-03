<?php
/**
 * خروج از حساب کاربری
 * فروشگاه دمنوش‌های گیاهی
 */

require_once 'config/functions.php';

// پاک کردن سشن
session_destroy();

// ریدایرکت به صفحه اصلی
redirect('index.php');
