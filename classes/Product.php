<?php
require_once __DIR__ . '/../config/database.php';

class Product {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /** Get all products (optionally filtered by seller) */
    public function getAll(?int $seller_id = null): array {
        if ($seller_id) {
            $stmt = $this->db->prepare("SELECT * FROM products WHERE seller_id = ? ORDER BY created_at DESC");
            $stmt->execute([$seller_id]);
        } else {
            $stmt = $this->db->query("SELECT p.*, u.name as seller_name FROM products p JOIN users u ON p.seller_id = u.id ORDER BY p.created_at DESC");
        }
        return $stmt->fetchAll();
    }

    /** Get a single product by ID */
    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /** Search products by name */
    public function search(string $keyword): array {
        $stmt = $this->db->prepare("
            SELECT p.*, u.name as seller_name
            FROM products p
            JOIN users u ON p.seller_id = u.id
            WHERE LOWER(p.name) LIKE ?
            ORDER BY p.created_at DESC
        ");
        $stmt->execute(['%' . strtolower($keyword) . '%']);
        return $stmt->fetchAll();
    }

    /** Add a new product */
    public function add(int $seller_id, string $name, string $description,
                        float $price, int $stock, string $image = ''): int {
        $stmt = $this->db->prepare("
            INSERT INTO products (seller_id, name, description, price, stock, image)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$seller_id, $name, $description, $price, $stock, $image]);
        return (int) $this->db->lastInsertId();
    }

    /** Update an existing product */
    public function update(int $id, string $name, string $description,
                           float $price, int $stock, string $image = ''): bool {
        $stmt = $this->db->prepare("
            UPDATE products
            SET name=?, description=?, price=?, stock=?, image=?
            WHERE id=?
        ");
        return $stmt->execute([$name, $description, $price, $stock, $image, $id]);
    }

    /** Delete a product */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /** Decrement stock after order */
    public function decrementStock(int $id, int $quantity): bool {
        $stmt = $this->db->prepare("
            UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?
        ");
        return $stmt->execute([$quantity, $id, $quantity]);
    }

    /**
     * Handle image upload.
     * Returns the filename on success or an error string.
     */
    public function uploadImage(array $file): string|false {
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        $maxSize = 2 * 1024 * 1024; // 2MB

        if (!in_array($file['type'], $allowed)) {
            return false;
        }
        if ($file['size'] > $maxSize) {
            return false;
        }

        $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('img_', true) . '.' . $ext;
        $dest     = __DIR__ . '/../images/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $dest)) {
            return $filename;
        }
        return false;
    }
}
