<?php
namespace App\Modules\Mail;

class MailController {
    public function send() {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || empty($input['to']) || empty($input['subject'])) {
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "Invalid payload"]);
            return;
        }

        // Mock sending email via standard PHP mail or external SMTP wrapper
        // mail($input['to'], $input['subject'], $input['body'] ?? '');

        echo json_encode([
            "status" => "success",
            "message" => "Email queued for delivery to " . $input['to']
        ]);
    }
}
