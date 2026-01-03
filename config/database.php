<?php
/**
 * تنظیمات اتصال به دیتابیس
 * فروشگاه دمنوش‌های گیاهی
 */

// تنظیمات دیتابیس
define('DB_HOST', 'localhost');
define('DB_NAME', 'herbal_tea_shop');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/**
 * کلاس اتصال به دیتابیس با PDO
 */
class Database {
    private static $instance = null;
    private $connection;
    
    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die('خطا در اتصال به دیتابیس: ' . $e->getMessage());
        }
    }
    
    /**
     * دریافت نمونه از کلاس (Singleton Pattern)
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * دریافت اتصال PDO
     */
    public function getConnection() {
        return $this->connection;
    }
    
    // جلوگیری از clone
    private function __clone() {}
}
