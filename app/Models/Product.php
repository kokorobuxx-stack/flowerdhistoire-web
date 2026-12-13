<?php

require_once __DIR__ . '/../../config/database.php';

class Product
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function all(): array
    {
        $stmt = $this->db->query('SELECT * FROM products ORDER BY id DESC');
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM products WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $product = $stmt->fetch();
        return $product ?: null;
    }

    public function skuExists(string $sku, ?int $ignoreId = null): bool
    {
        if ($ignoreId !== null) {
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM products WHERE sku = :sku AND id != :id');
            $stmt->execute([':sku' => $sku, ':id' => $ignoreId]);
        } else {
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM products WHERE sku = :sku');
            $stmt->execute([':sku' => $sku]);
        }
        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO products (sku, name, category, price, stock, image, description)
             VALUES (:sku, :name, :category, :price, :stock, :image, :description)'
        );
        return $stmt->execute([
            ':sku'         => $data['sku'],
            ':name'        => $data['name'],
            ':category'    => $data['category'],
            ':price'       => $data['price'],
            ':stock'       => $data['stock'],
            ':image'       => $data['image'],
            ':description' => $data['description'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE products
             SET sku = :sku, name = :name, category = :category, price = :price,
                 stock = :stock, image = :image, description = :description
             WHERE id = :id'
        );
        return $stmt->execute([
            ':sku'         => $data['sku'],
            ':name'        => $data['name'],
            ':category'    => $data['category'],
            ':price'       => $data['price'],
            ':stock'       => $data['stock'],
            ':image'       => $data['image'],
            ':description' => $data['description'],
            ':id'          => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}