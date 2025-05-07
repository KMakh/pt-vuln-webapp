<?php
class Auth {
    private static $instance = null;
    private $db;
    
    private function __construct() {
        $this->db = Db::getInstance();
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function register($email, $password) {
        // Check if user already exists
        $user = $this->db->fetch("SELECT * FROM users WHERE email = ?", [$email]);
        if ($user) {
            return ['success' => false, 'message' => 'User with this email already exists'];
        }
        
        // Hash password and create user
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $isAdmin = 0; // Default to regular user
        
        try {
            $this->db->query(
                "INSERT INTO users (email, password_hash, is_admin, created_at) VALUES (?, ?, ?, NOW())",
                [$email, $passwordHash, $isAdmin]
            );
            return ['success' => true, 'message' => 'Registration successful'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()];
        }
    }
    
    public function login($email, $password) {
        $user = $this->db->fetch("SELECT * FROM users WHERE email = ?", [$email]);
        
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return ['success' => false, 'message' => 'Invalid email or password'];
        }
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['is_admin'] = $user['is_admin'];
        
        return ['success' => true, 'message' => 'Login successful'];
    }
    
    public function logout() {
        session_unset();
        session_destroy();
        return ['success' => true, 'message' => 'Logout successful'];
    }
    
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
    
    public function isAdmin() {
        return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
    }
    
    public function getCurrentUserId() {
        return $_SESSION['user_id'] ?? null;
    }
}
?>
