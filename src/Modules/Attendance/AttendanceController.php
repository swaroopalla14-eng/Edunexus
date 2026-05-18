<?php
namespace App\Modules\Attendance;

use App\Database;
use PDO;

class AttendanceController {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function mark() {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || empty($input['student_id']) || empty($input['course_id'])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Invalid payload"]);
            return;
        }

        try {
            $stmt = $this->db->prepare("
                INSERT INTO attendance (institution_id, student_id, course_id, session_id, date, status, capturedVia, confidence, markedBy, location, remarks)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $input['institution_id'] ?? null,
                $input['student_id'],
                $input['course_id'],
                $input['session_id'] ?? null,
                $input['date'] ?? date('Y-m-d H:i:s'),
                $input['status'] ?? 'present',
                $input['capturedVia'] ?? 'manual',
                $input['confidence'] ?? 1.0,
                $input['markedBy'] ?? null,
                json_encode($input['location'] ?? []),
                $input['remarks'] ?? ''
            ]);
            
            echo json_encode([
                "status" => "success", 
                "message" => "Attendance marked", 
                "id" => $this->db->lastInsertId()
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }

    public function getStudentAttendance(string $studentId) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM attendance WHERE student_id = ? ORDER BY date DESC");
            $stmt->execute([$studentId]);
            echo json_encode(["status" => "success", "data" => $stmt->fetchAll()]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }
}
