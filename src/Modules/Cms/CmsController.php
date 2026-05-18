<?php
namespace App\Modules\Cms;

use App\Database;
use PDO;

class CmsController {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAllActive() {
        try {
            $stmt = $this->db->query("SELECT * FROM cms_items WHERE isActive = 1 ORDER BY order_idx ASC, created_at DESC");
            echo json_encode(["status" => "success", "data" => $stmt->fetchAll()]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }

    public function create() {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || empty($input['type']) || empty($input['title'])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Invalid payload"]);
            return;
        }

        try {
            $stmt = $this->db->prepare("
                INSERT INTO cms_items (type, title, content, imageUrl, videoUrl, actionUrl, isActive, order_idx)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $input['type'],
                $input['title'],
                $input['content'] ?? null,
                $input['imageUrl'] ?? null,
                $input['videoUrl'] ?? null,
                $input['actionUrl'] ?? null,
                (int)($input['isActive'] ?? 1),
                (int)($input['order_idx'] ?? 0)
            ]);
            
            echo json_encode([
                "status" => "success", 
                "message" => "CMS Item created", 
                "id" => $this->db->lastInsertId()
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }
}
