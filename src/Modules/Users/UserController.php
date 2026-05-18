<?php
namespace App\Modules\Users;

use App\Database;
use App\Models\User;
use PDO;

class UserController {
    private PDO $db;

    public function dashboard() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            // Uncomment to force login, for now bypass for testing
            // header('Location: /login');
            // exit;
            $_SESSION['user_name'] = 'Admin User';
        }

        try {
            // Fetch dynamic stats from database
            $stmt = $this->db->query("SELECT count(*) as count FROM courses");
            $courseCount = $stmt->fetch()['count'] ?? 0;

            $stmt = $this->db->query("SELECT count(*) as count FROM assignments");
            $assignmentCount = $stmt->fetch()['count'] ?? 0;

            $stmt = $this->db->query("SELECT count(*) as count FROM students");
            $studentCount = $stmt->fetch()['count'] ?? 0;

            $stmt = $this->db->query("SELECT * FROM cms_items WHERE type = 'announcement' AND isActive = 1 ORDER BY created_at DESC LIMIT 3");
            $announcements = $stmt->fetchAll() ?: [];

        } catch (\Exception $e) {
            $courseCount = 0; $assignmentCount = 0; $studentCount = 0;
            $announcements = [];
        }

        require __DIR__ . '/../../views/users/dashboard.php';
    }

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        try {
            $stmt = $this->db->query("SELECT id, institution_id, name, email, role, department, isActive, created_at FROM users");
            echo json_encode(["status" => "success", "data" => $stmt->fetchAll()]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }

    public function getById(string $id) {
        try {
            $stmt = $this->db->prepare("SELECT id, institution_id, name, email, role, department, isActive, created_at FROM users WHERE id = ?");
            $stmt->execute([$id]);
            $doc = $stmt->fetch();
            
            if (!$doc) {
                http_response_code(404);
                echo json_encode(["status" => "error", "message" => "User not found"]);
                return;
            }
            echo json_encode(["status" => "success", "data" => $doc]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }

    public function create() {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || !isset($input['email'])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Invalid payload"]);
            return;
        }

        try {
            $pwd = password_hash($input['password'] ?? 'default', PASSWORD_BCRYPT);
            
            $stmt = $this->db->prepare("
                INSERT INTO users (institution_id, name, email, passwordHash, role, department, isActive)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $input['institution_id'] ?? null,
                $input['name'] ?? 'Unknown',
                strtolower($input['email']),
                $pwd,
                $input['role'] ?? 'student',
                $input['department'] ?? 'None',
                (int)($input['isActive'] ?? 1)
            ]);
            
            echo json_encode([
                "status" => "success", 
                "message" => "User created", 
                "id" => $this->db->lastInsertId()
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }

    public function delete(string $id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$id]);
            
            if ($stmt->rowCount() === 0) {
                http_response_code(404);
                echo json_encode(["status" => "error", "message" => "User not found"]);
            } else {
                echo json_encode(["status" => "success", "message" => "User deleted"]);
            }
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }
}
