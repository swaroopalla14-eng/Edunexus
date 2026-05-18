<?php
namespace App\Modules\Finance;

use App\Database;
use PDO;

class FinanceController {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getStudentFees(string $studentId) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM fees WHERE student_id = ? ORDER BY dueDate ASC");
            $stmt->execute([$studentId]);
            $fees = $stmt->fetchAll();

            foreach ($fees as &$f) {
                $f['transactions'] = json_decode($f['transactions'] ?? '[]', true);
            }

            echo json_encode(["status" => "success", "data" => $fees]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }

    public function generateFee() {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || empty($input['student_id']) || empty($input['feeType'])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Invalid payload"]);
            return;
        }

        try {
            $stmt = $this->db->prepare("
                INSERT INTO fees (institution_id, student_id, feeType, totalAmount, dueDate, academicYear, semester, transactions)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $input['institution_id'] ?? null,
                $input['student_id'],
                $input['feeType'],
                $input['totalAmount'] ?? 0,
                $input['dueDate'] ?? date('Y-m-d H:i:s', strtotime('+30 days')),
                $input['academicYear'] ?? date('Y'),
                $input['semester'] ?? null,
                json_encode([])
            ]);
            
            echo json_encode([
                "status" => "success", 
                "message" => "Fee record generated", 
                "id" => $this->db->lastInsertId()
            ]);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }

    public function recordPayment(string $feeId) {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || empty($input['amount']) || empty($input['method'])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Invalid payment data"]);
            return;
        }

        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("SELECT totalAmount, paidAmount, transactions FROM fees WHERE id = ?");
            $stmt->execute([$feeId]);
            $fee = $stmt->fetch();

            if (!$fee) {
                $this->db->rollBack();
                http_response_code(404);
                echo json_encode(["status" => "error", "message" => "Fee not found"]);
                return;
            }

            $amount = (float)$input['amount'];
            $newPaid = $fee['paidAmount'] + $amount;
            $status = ($newPaid >= $fee['totalAmount']) ? 'paid' : 'partial';

            $transactions = json_decode($fee['transactions'] ?? '[]', true);
            $transactions[] = [
                'amount' => $amount,
                'method' => $input['method'],
                'transactionId' => $input['transactionId'] ?? uniqid('txn_'),
                'date' => date('c'),
                'notes' => $input['notes'] ?? '',
                'receiptUrl' => $input['receiptUrl'] ?? ''
            ];

            $updateStmt = $this->db->prepare("
                UPDATE fees 
                SET paidAmount = ?, status = ?, transactions = ? 
                WHERE id = ?
            ");
            $updateStmt->execute([
                $newPaid,
                $status,
                json_encode($transactions),
                $feeId
            ]);

            $this->db->commit();

            echo json_encode([
                "status" => "success", 
                "message" => "Payment recorded",
                "newStatus" => $status
            ]);
        } catch (\Exception $e) {
            $this->db->rollBack();
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }
}
