<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/src/Database.php';

use App\Database;

$db = Database::getInstance()->getConnection();

echo "Starting Database Seed...\n";

try {
    $db->beginTransaction();

    // 1. Clear existing data
    $tables = ['users', 'institutions', 'students', 'faculty', 'courses', 'class_sessions', 'attendance', 'assignments', 'submissions', 'library_books', 'book_issues', 'results', 'result_subjects', 'timetables', 'cms_items', 'fees'];
    foreach ($tables as $table) {
        $db->exec("DELETE FROM $table");
        // Reset autoincrement
        $db->exec("DELETE FROM sqlite_sequence WHERE name='$table'");
    }

    echo "Cleared old data.\n";

    // 2. Insert Institution
    $db->exec("INSERT INTO institutions (name, domain, address, subscriptionPlan) VALUES ('Sri Vasavi Engineering College', 'srivasaviengg.ac.in', '{\"city\":\"Tadepalligudem\", \"state\":\"AP\"}', 'enterprise')");
    $instId = $db->lastInsertId();

    // 3. Insert Admin User
    $adminPwd = password_hash('password', PASSWORD_BCRYPT);
    $db->exec("INSERT INTO users (institution_id, name, email, passwordHash, role, department) VALUES ($instId, 'Admin User', 'admin@example.com', '$adminPwd', 'super_admin', 'Administration')");

    // 4. Insert Faculty
    $facPwd = password_hash('faculty123', PASSWORD_BCRYPT);
    $db->exec("INSERT INTO users (institution_id, name, email, passwordHash, role, department) VALUES ($instId, 'Dr. John Doe', 'john.doe@srivasaviengg.ac.in', '$facPwd', 'faculty', 'CSE')");
    $facUserId = $db->lastInsertId();
    $db->exec("INSERT INTO faculty (institution_id, user_id, employeeId, department, designation) VALUES ($instId, $facUserId, 'EMP001', 'CSE', 'Professor')");
    $facId = $db->lastInsertId();

    // 5. Insert Students
    $stdPwd = password_hash('student123', PASSWORD_BCRYPT);
    for ($i = 1; $i <= 5; $i++) {
        $db->exec("INSERT INTO users (institution_id, name, email, passwordHash, role, department) VALUES ($instId, 'Student $i', 'student$i@example.com', '$stdPwd', 'student', 'CSE')");
        $stdUserId = $db->lastInsertId();
        $db->exec("INSERT INTO students (institution_id, user_id, rollNumber, admissionNumber, department, program, semester, year, batch) VALUES ($instId, $stdUserId, '23CSE00$i', 'ADM-23-00$i', 'CSE', 'B.Tech', 3, 2, '2023')");
    }

    // 6. Insert Courses
    $db->exec("INSERT INTO courses (institution_id, code, title, department, program, semester, credits, academicYear) VALUES ($instId, 'CS201', 'Data Structures', 'CSE', 'B.Tech', 3, 4, '2023-2024')");
    $courseId = $db->lastInsertId();
    $db->exec("INSERT INTO courses (institution_id, code, title, department, program, semester, credits, academicYear) VALUES ($instId, 'CS202', 'Database Management', 'CSE', 'B.Tech', 3, 4, '2023-2024')");

    // 7. Insert Class Sessions
    $db->exec("INSERT INTO class_sessions (institution_id, course_id, faculty_id, date, startTime, endTime, room, type) VALUES ($instId, $courseId, $facId, '" . date('Y-m-d') . "', '09:00', '10:40', 'Room 101', 'lecture')");
    
    // 8. Insert Library Books
    $db->exec("INSERT INTO library_books (institution_id, isbn, title, authors, publisher, year, totalCopies, availableCopies) VALUES ($instId, '978-0131103627', 'The C Programming Language', '[\"Brian W. Kernighan\", \"Dennis M. Ritchie\"]', 'Prentice Hall', 1988, 10, 8)");
    $db->exec("INSERT INTO library_books (institution_id, isbn, title, authors, publisher, year, totalCopies, availableCopies) VALUES ($instId, '978-1118063330', 'Operating System Concepts', '[\"Abraham Silberschatz\", \"Peter B. Galvin\", \"Greg Gagne\"]', 'Wiley', 2012, 5, 5)");

    // 9. Insert Announcements (CMS)
    $db->exec("INSERT INTO cms_items (type, title, content, isActive) VALUES ('announcement', 'Welcome to the New Academic Year!', 'We are excited to launch the unified PHP platform for all students and faculty.', 1)");
    $db->exec("INSERT INTO cms_items (type, title, content, isActive) VALUES ('announcement', 'Library Due Dates Extended', 'All library book due dates are extended to the end of the month due to exams.', 1)");

    $db->commit();
    echo "Database seeding completed successfully. 🚀\n";

} catch (\Exception $e) {
    $db->rollBack();
    echo "Seed Error: " . $e->getMessage() . "\n";
}
