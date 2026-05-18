<?php
namespace App\Modules\Proctoring;

use App\Database;
use PDO;

class ProctoringController {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function startSession() {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || empty($input['student_id']) || empty($input['exam_id'])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Invalid payload"]);
            return;
        }

        try {
            $stmt = $this->db->prepare("
                INSERT INTO proctoring_sessions (institution_id, student_id, exam_id, startTime, logs)
                VALUES (?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $input['institution_id'] ?? null,
                $input['student_id'],
                $input['exam_id'],
                date('Y-m-d H:i:s'),
                json_encode([])
            ]);
            
            echo json_encode([
                "status" => "success", 
                "message" => "Proctoring session started", 
                "id" => $this->db->lastInsertId()
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }

    public function logViolation(string $sessionId) {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || empty($input['violation'])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Invalid violation payload"]);
            return;
        }

        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("SELECT logs, violationCount FROM proctoring_sessions WHERE id = ?");
            $stmt->execute([$sessionId]);
            $session = $stmt->fetch();

            if (!$session) {
                $this->db->rollBack();
                http_response_code(404);
                echo json_encode(["status" => "error", "message" => "Session not found"]);
                return;
            }

            $logs = json_decode($session['logs'] ?? '[]', true);
            $logs[] = [
                'violation' => $input['violation'],
                'timestamp' => date('c'),
                'evidenceScreenshotUrl' => $input['screenshot'] ?? null,
                'confidence' => $input['confidence'] ?? 0,
                'metadata' => $input['metadata'] ?? ''
            ];

            $newCount = $session['violationCount'] + 1;
            $status = ($newCount >= 5) ? 'flagged' : 'active';

            $updateStmt = $this->db->prepare("UPDATE proctoring_sessions SET logs = ?, violationCount = ?, status = ? WHERE id = ?");
            $updateStmt->execute([
                json_encode($logs),
                $newCount,
                $status,
                $sessionId
            ]);

            $this->db->commit();
            
            echo json_encode([
                "status" => "success", 
                "message" => "Violation logged",
                "newCount" => $newCount,
                "sessionStatus" => $status
            ]);
        } catch (\Exception $e) {
            $this->db->rollBack();
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }
}
