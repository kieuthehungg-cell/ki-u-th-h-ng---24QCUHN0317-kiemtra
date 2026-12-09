<?php
require_once __DIR__ . '/../config/database.php';

class Product
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /** Lấy danh sách sản phẩm kèm tên danh mục (JOIN), có thể lọc theo danh mục */
    public function all(?int $categoryId = null): array
    {
        $sql = 'SELECT p.id, p.name, p.price, p.quantity, c.name AS category_name
                FROM products p
                INNER JOIN categories c ON p.category_id = c.id';
        $params = [];

        if ($categoryId) {
            $sql .= ' WHERE p.category_id = :cid';
            $params[':cid'] = $categoryId;
        }
        $sql .= ' ORDER BY p.id DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function create(string $name, float $price, int $quantity, int $categoryId): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO products (name, price, quantity, category_id)
             VALUES (:name, :price, :quantity, :category_id)'
        );
        return $stmt->execute([
            ':name'        => $name,
            ':price'       => $price,
            ':quantity'    => $quantity,
            ':category_id' => $categoryId,
        ]);
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, name, price, quantity, category_id FROM products WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function update(int $id, string $name, float $price, int $quantity, int $categoryId): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE products
             SET name = :name, price = :price, quantity = :quantity, category_id = :category_id
             WHERE id = :id'
        );
        return $stmt->execute([
            ':name'        => $name,
            ':price'       => $price,
            ':quantity'    => $quantity,
            ':category_id' => $categoryId,
            ':id'          => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
