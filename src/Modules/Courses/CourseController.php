<?php
namespace App\Modules\Courses;

use App\Database;
use App\Models\Course;
use PDO;

class CourseController {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        try {
            $stmt = $this->db->query("SELECT * FROM courses");
            echo json_encode(["status" => "success", "data" => $stmt->fetchAll()]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }

    public function getById(string $id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM courses WHERE id = ?");
            $stmt->execute([$id]);
            $doc = $stmt->fetch();
            
            if (!$doc) {
                http_response_code(404);
                echo json_encode(["status" => "error", "message" => "Course not found"]);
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
        if (!$input || empty($input['code'])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Invalid payload"]);
            return;
        }

        try {
            $stmt = $this->db->prepare("
                INSERT INTO courses (institution_id, code, title, department, program, semester, credits, type, isActive, academicYear)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $input['institution_id'] ?? null,
                $input['code'],
                $input['title'] ?? '',
                $input['department'] ?? '',
                $input['program'] ?? '',
                (int)($input['semester'] ?? 1),
                (int)($input['credits'] ?? 3),
                $input['type'] ?? 'core',
                (int)($input['isActive'] ?? 1),
                $input['academicYear'] ?? date('Y')
            ]);
            
            echo json_encode([
                "status" => "success", 
                "message" => "Course created", 
                "id" => $this->db->lastInsertId()
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }

    public function delete(string $id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM courses WHERE id = ?");
            $stmt->execute([$id]);
            
            if ($stmt->rowCount() === 0) {
                http_response_code(404);
                echo json_encode(["status" => "error", "message" => "Course not found"]);
            } else {
                echo json_encode(["status" => "success", "message" => "Course deleted"]);
            }
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }
}
