<?php
namespace App\Modules\Faculty;

use App\Database;
use PDO;

class FacultyController {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        try {
            $stmt = $this->db->query("SELECT * FROM faculty");
            echo json_encode(["status" => "success", "data" => $stmt->fetchAll()]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }

    public function getById(string $id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM faculty WHERE id = ?");
            $stmt->execute([$id]);
            $doc = $stmt->fetch();
            
            if (!$doc) {
                http_response_code(404);
                echo json_encode(["status" => "error", "message" => "Faculty not found"]);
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
        if (!$input || empty($input['employeeId']) || empty($input['user_id'])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Invalid payload"]);
            return;
        }

        try {
            $stmt = $this->db->prepare("
                INSERT INTO faculty (institution_id, user_id, employeeId, department, designation, specialization, qualification, joiningDate)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $input['institution_id'] ?? null,
                $input['user_id'],
                $input['employeeId'],
                $input['department'] ?? 'CS',
                $input['designation'] ?? 'Asst. Prof',
                json_encode($input['specialization'] ?? []),
                json_encode($input['qualification'] ?? []),
                $input['joiningDate'] ?? date('Y-m-d')
            ]);
            
            echo json_encode([
                "status" => "success", 
                "message" => "Faculty created", 
                "id" => $this->db->lastInsertId()
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }
}
