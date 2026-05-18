<?php
namespace App\Modules\ClassSessions;

use App\Database;
use PDO;

class ClassSessionController {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        try {
            $stmt = $this->db->query("SELECT * FROM class_sessions");
            echo json_encode(["status" => "success", "data" => $stmt->fetchAll()]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }

    public function create() {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || empty($input['course_id']) || empty($input['date'])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Invalid payload"]);
            return;
        }

        try {
            $stmt = $this->db->prepare("
                INSERT INTO class_sessions (institution_id, course_id, faculty_id, date, startTime, endTime, room, type, attendanceOpen)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $input['institution_id'] ?? null,
                $input['course_id'],
                $input['faculty_id'] ?? 1,
                $input['date'],
                $input['startTime'] ?? '09:00',
                $input['endTime'] ?? '10:00',
                $input['room'] ?? '',
                $input['type'] ?? 'lecture',
                (int)($input['attendanceOpen'] ?? 0)
            ]);
            
            echo json_encode([
                "status" => "success", 
                "message" => "Class session created", 
                "id" => $this->db->lastInsertId()
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }
}
