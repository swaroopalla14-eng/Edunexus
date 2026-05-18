<?php
namespace App\Modules\Library;

use App\Database;
use PDO;

class LibraryController {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAllBooks() {
        try {
            $stmt = $this->db->query("SELECT * FROM library_books");
            echo json_encode(["status" => "success", "data" => $stmt->fetchAll()]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }

    public function create() {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || empty($input['isbn']) || empty($input['title'])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Invalid payload"]);
            return;
        }

        try {
            $stmt = $this->db->prepare("
                INSERT INTO library_books (institution_id, isbn, title, authors, publisher, year, edition, categories, departments, totalCopies, availableCopies, location, digitalUrl, coverUrl, description)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $input['institution_id'] ?? null,
                $input['isbn'],
                $input['title'],
                json_encode($input['authors'] ?? []),
                $input['publisher'] ?? null,
                $input['year'] ?? null,
                $input['edition'] ?? null,
                json_encode($input['categories'] ?? []),
                json_encode($input['departments'] ?? []),
                (int)($input['totalCopies'] ?? 1),
                (int)($input['availableCopies'] ?? 1),
                $input['location'] ?? null,
                $input['digitalUrl'] ?? null,
                $input['coverUrl'] ?? null,
                $input['description'] ?? null
            ]);
            
            echo json_encode([
                "status" => "success", 
                "message" => "Book created", 
                "id" => $this->db->lastInsertId()
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }

    public function issueBook() {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || empty($input['book_id']) || empty($input['student_id'])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Invalid payload"]);
            return;
        }

        try {
            // Transaction to decrement availableCopies and insert issue record
            $this->db->beginTransaction();

            // Check availability
            $stmt = $this->db->prepare("SELECT availableCopies FROM library_books WHERE id = ?");
            $stmt->execute([$input['book_id']]);
            $book = $stmt->fetch();

            if (!$book || $book['availableCopies'] <= 0) {
                $this->db->rollBack();
                http_response_code(400);
                echo json_encode(["status" => "error", "message" => "Book not available"]);
                return;
            }

            // Decrement copy
            $stmt = $this->db->prepare("UPDATE library_books SET availableCopies = availableCopies - 1 WHERE id = ?");
            $stmt->execute([$input['book_id']]);

            // Create issue record
            $stmt = $this->db->prepare("
                INSERT INTO book_issues (book_id, student_id, issuedAt, dueDate)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([
                $input['book_id'],
                $input['student_id'],
                date('Y-m-d H:i:s'),
                date('Y-m-d H:i:s', strtotime('+14 days')) // Two week checkout
            ]);

            $this->db->commit();
            
            echo json_encode([
                "status" => "success", 
                "message" => "Book issued", 
                "id" => $this->db->lastInsertId()
            ]);
        } catch (\Exception $e) {
            $this->db->rollBack();
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }
}
