<?php
namespace App\Modules\Institutions;

use App\Database;
use PDO;

class InstitutionController {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        try {
            $stmt = $this->db->query("SELECT * FROM institutions");
            echo json_encode(["status" => "success", "data" => $stmt->fetchAll()]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }

    public function getById(string $id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM institutions WHERE id = ?");
            $stmt->execute([$id]);
            $doc = $stmt->fetch();
            
            if (!$doc) {
                http_response_code(404);
                echo json_encode(["status" => "error", "message" => "Institution not found"]);
                return;
            }

            // Decode JSON strings back to arrays
            $doc['address'] = json_decode($doc['address'] ?? '{}', true);
            $doc['settings'] = json_decode($doc['settings'] ?? '{}', true);

            echo json_encode(["status" => "success", "data" => $doc]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }

    public function create() {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || empty($input['name']) || empty($input['domain'])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Invalid payload"]);
            return;
        }

        try {
            $stmt = $this->db->prepare("
                INSERT INTO institutions (name, domain, address, logo, subscriptionPlan, settings)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $input['name'],
                $input['domain'],
                json_encode($input['address'] ?? []),
                $input['logo'] ?? null,
                $input['subscriptionPlan'] ?? 'basic',
                json_encode($input['settings'] ?? [])
            ]);
            
            echo json_encode([
                "status" => "success", 
                "message" => "Institution created", 
                "id" => $this->db->lastInsertId()
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }
}
