<?php
namespace App\Modules\Results;

use App\Database;
use PDO;

class ResultController {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getStudentResults(string $studentId) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM results WHERE student_id = ? ORDER BY academicYear DESC, semester DESC");
            $stmt->execute([$studentId]);
            $results = $stmt->fetchAll();

            foreach ($results as &$res) {
                $subStmt = $this->db->prepare("SELECT * FROM result_subjects WHERE result_id = ?");
                $subStmt->execute([$res['id']]);
                $res['subjects'] = $subStmt->fetchAll();
            }

            echo json_encode(["status" => "success", "data" => $results]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }

    public function create() {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || empty($input['student_id']) || empty($input['academicYear'])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Invalid payload"]);
            return;
        }

        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                INSERT INTO results (institution_id, student_id, academicYear, semester, sgpa, creditsEarned, totalCredits, result, publishedAt)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $input['institution_id'] ?? null,
                $input['student_id'],
                $input['academicYear'],
                (int)($input['semester'] ?? 1),
                $input['sgpa'] ?? 0,
                $input['creditsEarned'] ?? 0,
                $input['totalCredits'] ?? 0,
                $input['result'] ?? 'pass',
                $input['publishedAt'] ?? date('Y-m-d H:i:s')
            ]);
            
            $resultId = $this->db->lastInsertId();

            if (!empty($input['subjects']) && is_array($input['subjects'])) {
                $subStmt = $this->db->prepare("
                    INSERT INTO result_subjects (result_id, course_id, internalMarks, externalMarks, totalMarks, grade, gradePoints, credits, isArrear, attemptNumber)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                foreach ($input['subjects'] as $sub) {
                    $subStmt->execute([
                        $resultId,
                        $sub['course_id'],
                        $sub['internalMarks'] ?? 0,
                        $sub['externalMarks'] ?? 0,
                        $sub['totalMarks'] ?? 0,
                        $sub['grade'] ?? 'F',
                        $sub['gradePoints'] ?? 0,
                        $sub['credits'] ?? 0,
                        (int)($sub['isArrear'] ?? 0),
                        (int)($sub['attemptNumber'] ?? 1)
                    ]);
                }
            }

            $this->db->commit();

            echo json_encode([
                "status" => "success", 
                "message" => "Result created", 
                "id" => $resultId
            ]);
        } catch (\Exception $e) {
            $this->db->rollBack();
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }
}
