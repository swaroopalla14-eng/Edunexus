<?php
namespace App\Modules\Auth;

use App\Database;
use PDO;

class AuthController {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function showLogin() {
        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['error']);
        
        require __DIR__ . '/../../views/auth/login.php';
    }

    public function handleLogin() {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $_SESSION['error'] = 'Please enter both email and password.';
            header('Location: /login');
            exit;
        }

        try {
            $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([strtolower($email)]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['passwordHash'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                header('Location: /dashboard');
                exit;
            } else {
                $_SESSION['error'] = 'Invalid credentials or user not found.';
                header('Location: /login');
                exit;
            }

        } catch (\Exception $e) {
            $_SESSION['error'] = 'System Error: ' . $e->getMessage();
            header('Location: /login');
            exit;
        }
    }
}
