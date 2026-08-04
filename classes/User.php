<?php
require_once __DIR__ . '/../config/database.php';

class User {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Register a new user.
     * Returns true on success, or an error message string on failure.
     */
    public function register(string $name, string $email, string $password, string $role = 'customer'): bool|string {
        // Check if email already exists
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            return "This email is already registered.";
        }

        $hashed = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare("
            INSERT INTO users (name, email, password, role)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$name, $email, $hashed, $role]);
        return true;
    }

    /**
     * Login a user.
     * Returns the user array on success, or an error message string on failure.
     */
    public function login(string $email, string $password): array|string {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user) {
            return "No account found with this email.";
        }

        if (!password_verify($password, $user['password'])) {
            return "Incorrect password.";
        }

        return $user;
    }

    /**
     * Get a user by ID.
     */
    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }
}
