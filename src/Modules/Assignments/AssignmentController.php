<?php
namespace App\Modules\Assignments;

use App\Database;
use PDO;

class AssignmentController {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        try {
            $stmt = $this->db->query("SELECT * FROM assignments");
            echo json_encode(["status" => "success", "data" => $stmt->fetchAll()]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }

    public function getById(string $id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM assignments WHERE id = ?");
            $stmt->execute([$id]);
            $assignment = $stmt->fetch();
            
            if (!$assignment) {
                http_response_code(404);
                echo json_encode(["status" => "error", "message" => "Assignment not found"]);
                return;
            }

            // Fetch related submissions
            $subStmt = $this->db->prepare("SELECT * FROM submissions WHERE assignment_id = ?");
            $subStmt->execute([$id]);
            $assignment['submissions'] = $subStmt->fetchAll();

            // Decode JSON attachments if exists
            $assignment['attachmentUrls'] = json_decode($assignment['attachmentUrls'] ?? '[]', true);

            echo json_encode(["status" => "success", "data" => $assignment]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }

    public function create() {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || empty($input['course_id']) || empty($input['title'])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Invalid payload"]);
            return;
        }

        try {
            $stmt = $this->db->prepare("
                INSERT INTO assignments (institution_id, course_id, faculty_id, title, description, attachmentUrls, dueDate, maxMarks, aiGradingEnabled)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $input['institution_id'] ?? null,
                $input['course_id'],
                $input['faculty_id'] ?? 1, // Defaulting to 1 for dummy testing
                $input['title'],
                $input['description'] ?? '',
                json_encode($input['attachmentUrls'] ?? []),
                $input['dueDate'] ?? date('Y-m-d H:i:s', strtotime('+7 days')),
                (int)($input['maxMarks'] ?? 100),
                (int)($input['aiGradingEnabled'] ?? 0)
            ]);
            
            echo json_encode([
                "status" => "success", 
                "message" => "Assignment created", 
                "id" => $this->db->lastInsertId()
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }

    public function submit(string $assignmentId) {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || empty($input['student_id'])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Invalid payload"]);
            return;
        }

        try {
            $stmt = $this->db->prepare("
                INSERT INTO submissions (assignment_id, student_id, fileUrls, text, status)
                VALUES (?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $assignmentId,
                $input['student_id'],
                json_encode($input['fileUrls'] ?? []),
                $input['text'] ?? null,
                'submitted'
            ]);
            
            echo json_encode([
                "status" => "success", 
                "message" => "Submission recorded", 
                "id" => $this->db->lastInsertId()
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }
}
