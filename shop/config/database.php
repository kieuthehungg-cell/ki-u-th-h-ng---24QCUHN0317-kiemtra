<?php
// Kết nối PDO (cấu hình mặc định của XAMPP)
class Database
{
    private static ?PDO $pdo = null;

    public static function getConnection(): PDO
    {
        if (self::$pdo === null) {
            $host = 'localhost';
            $db   = 'shop_db';
            $user = 'root';
            $pass = '';

            self::$pdo = new PDO(
                "mysql:host=$host;dbname=$db;charset=utf8mb4",
                $user,
                $pass,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
            self::ensureSchema(self::$pdo);
        }
        return self::$pdo;
    }

    /** Tự thêm cột còn thiếu nếu bảng products được tạo từ phiên bản cũ */
    private static function ensureSchema(PDO $pdo): void
    {
        $has = $pdo->query("SHOW COLUMNS FROM products LIKE 'quantity'")->fetch();
        if (!$has) {
            $pdo->exec('ALTER TABLE products ADD COLUMN quantity INT NOT NULL DEFAULT 0 AFTER price');
        }

        // Bảng cũ có cột sku UNIQUE mà form không nhập -> các dòng trùng '' gây lỗi 1062.
        // Cho phép NULL (UNIQUE chấp nhận nhiều NULL) và đổi '' cũ thành NULL.
        $sku = $pdo->query("SHOW COLUMNS FROM products LIKE 'sku'")->fetch();
        if ($sku) {
            if ($sku['Null'] === 'NO') {
                $pdo->exec('ALTER TABLE products MODIFY sku VARCHAR(' . (preg_match('/\((\d+)\)/', $sku['Type'], $m) ? $m[1] : 50) . ') NULL DEFAULT NULL');
            }
            $pdo->exec("UPDATE products SET sku = NULL WHERE sku = ''");
        }
    }
}
