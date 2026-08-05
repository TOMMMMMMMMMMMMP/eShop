<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Product.php';

class Order {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Create a new order from the cart.
     * Returns the new order ID on success, or an error string.
     */
    public function create(int $customer_id, array $cart, string $address): int|string {
        if (empty($cart)) {
            return "Your cart is empty.";
        }

        // Calculate total
        $total = array_reduce($cart, function($sum, $item) {
            return $sum + ($item['price'] * $item['qty']);
        }, 0);

        try {
            $this->db->beginTransaction();

            // Insert order
            $stmt = $this->db->prepare("
                INSERT INTO orders (customer_id, total, address)
                VALUES (?, ?, ?)
            ");
            $stmt->execute([$customer_id, $total, $address]);
            $order_id = (int) $this->db->lastInsertId();

            $productObj = new Product();

            // Insert order items + decrement stock
            foreach ($cart as $item) {
                $product = $productObj->getById((int) $item['id']);

                if (!$product) {
                    $this->db->rollBack();
                    return "Product '{$item['name']}' no longer exists.";
                }

                if ($product['stock'] < $item['qty']) {
                    $this->db->rollBack();
                    return "Not enough stock for '{$item['name']}'. Only {$product['stock']} left.";
                }

                $stmt = $this->db->prepare("
                    INSERT INTO order_items (order_id, product_id, quantity, price)
                    VALUES (?, ?, ?, ?)
                ");
                $stmt->execute([$order_id, $item['id'], $item['qty'], $item['price']]);

                $productObj->decrementStock((int) $item['id'], $item['qty']);
            }

            $this->db->commit();
            return $order_id;

        } catch (PDOException $e) {
            $this->db->rollBack();
            return "Order failed: " . $e->getMessage();
        }
    }

    /**
     * Get an order by ID with its items.
     */
    public function getById(int $order_id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$order_id]);
        $order = $stmt->fetch();
        if (!$order) return null;

        $stmt = $this->db->prepare("
            SELECT oi.*, p.name, p.image
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = ?
        ");
        $stmt->execute([$order_id]);
        $order['items'] = $stmt->fetchAll();
        return $order;
    }

    /**
     * Get all orders for a customer.
     */
    public function getByCustomer(int $customer_id): array {
        $stmt = $this->db->prepare("
            SELECT * FROM orders WHERE customer_id = ?
            ORDER BY created_at DESC
        ");
        $stmt->execute([$customer_id]);
        return $stmt->fetchAll();
    }
}
