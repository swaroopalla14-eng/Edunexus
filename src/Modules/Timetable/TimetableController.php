<?php
namespace App\Modules\Timetable;

use App\Database;
use PDO;

class TimetableController {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getTimetable() {
        $department = $_GET['department'] ?? null;
        $semester = $_GET['semester'] ?? null;

        try {
            $query = "SELECT * FROM timetables WHERE 1=1";
            $params = [];
            
            if ($department) {
                $query .= " AND department = ?";
                $params[] = $department;
            }
            if ($semester) {
                $query .= " AND semester = ?";
                $params[] = $semester;
            }

            $stmt = $this->db->prepare($query);
            $stmt->execute($params);
            $timetables = $stmt->fetchAll();

            foreach ($timetables as &$t) {
                $t['schedule'] = json_decode($t['schedule'] ?? '{}', true);
            }

            echo json_encode(["status" => "success", "data" => $timetables]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }

    public function create() {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || empty($input['department']) || empty($input['academicYear'])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Invalid payload"]);
            return;
        }

        try {
            $stmt = $this->db->prepare("
                INSERT INTO timetables (institution_id, department, program, semester, section, academicYear, schedule, generatedByAI, effectiveFrom)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $input['institution_id'] ?? null,
                $input['department'],
                $input['program'] ?? 'BTech',
                (int)($input['semester'] ?? 1),
                $input['section'] ?? 'A',
                $input['academicYear'],
                json_encode($input['schedule'] ?? []),
                (int)($input['generatedByAI'] ?? 0),
                $input['effectiveFrom'] ?? date('Y-m-d')
            ]);
            
            echo json_encode([
                "status" => "success", 
                "message" => "Timetable created", 
                "id" => $this->db->lastInsertId()
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }
}
