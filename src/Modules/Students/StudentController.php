<?php
namespace App\Modules\Students;

use App\Database;
use PDO;

class StudentController {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        try {
            $stmt = $this->db->query("SELECT * FROM students");
            echo json_encode(["status" => "success", "data" => $stmt->fetchAll()]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }

    public function getById(string $id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM students WHERE id = ?");
            $stmt->execute([$id]);
            $doc = $stmt->fetch();
            
            if (!$doc) {
                http_response_code(404);
                echo json_encode(["status" => "error", "message" => "Student not found"]);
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
        if (!$input || empty($input['rollNumber']) || empty($input['user_id'])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Invalid payload"]);
            return;
        }

        try {
            $stmt = $this->db->prepare("
                INSERT INTO students (institution_id, user_id, rollNumber, admissionNumber, department, program, semester, year, batch, section, admissionDate)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $input['institution_id'] ?? null,
                $input['user_id'],
                $input['rollNumber'],
                $input['admissionNumber'] ?? uniqid('ADM-'),
                $input['department'] ?? 'CS',
                $input['program'] ?? 'BTech',
                (int)($input['semester'] ?? 1),
                (int)($input['year'] ?? 1),
                $input['batch'] ?? date('Y'),
                $input['section'] ?? 'A',
                $input['admissionDate'] ?? date('Y-m-d')
            ]);
            
            echo json_encode([
                "status" => "success", 
                "message" => "Student created", 
                "id" => $this->db->lastInsertId()
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }
}
