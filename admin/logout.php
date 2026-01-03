<?php
/**
 * خروج ادمین
 */

require_once '../config/functions.php';

unset($_SESSION['admin_id']);
unset($_SESSION['admin_name']);
unset($_SESSION['is_super_admin']);

redirect('login.php');
