<?php
namespace App;

use PDO;
use PDOException;

class Database {
    private static ?Database $instance = null;
    private ?PDO $connection = null;

    private function __construct() {
        $dbFile = __DIR__ . '/../database.sqlite';
        $isNew = !file_exists($dbFile);

        try {
            $this->connection = new PDO("sqlite:" . $dbFile);
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            if ($isNew) {
                $this->initializeSchema();
            }
        } catch (PDOException $e) {
            die(json_encode(["error" => "Database connection failed: " . $e->getMessage()]));
        }
    }

    private function initializeSchema() {
        // Create initial tables
        $this->connection->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                institution_id INTEGER NULL,
                name TEXT NOT NULL,
                email TEXT NOT NULL UNIQUE,
                passwordHash TEXT NOT NULL,
                role TEXT DEFAULT 'student',
                department TEXT DEFAULT 'None',
                isActive INTEGER DEFAULT 1,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");

        $this->connection->exec("
            CREATE TABLE IF NOT EXISTS courses (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                institution_id INTEGER NULL,
                code TEXT NOT NULL,
                title TEXT NOT NULL,
                department TEXT NOT NULL,
                program TEXT NOT NULL,
                semester INTEGER NOT NULL,
                credits INTEGER NOT NULL,
                type TEXT DEFAULT 'core',
                isActive INTEGER DEFAULT 1,
                academicYear TEXT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");

        $this->connection->exec("
            CREATE TABLE IF NOT EXISTS assignments (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                institution_id INTEGER NULL,
                course_id INTEGER NOT NULL,
                faculty_id INTEGER NOT NULL,
                title TEXT NOT NULL,
                description TEXT NOT NULL,
                attachmentUrls TEXT,
                dueDate DATETIME NOT NULL,
                maxMarks INTEGER NOT NULL,
                aiGradingEnabled INTEGER DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");

        $this->connection->exec("
            CREATE TABLE IF NOT EXISTS submissions (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                assignment_id INTEGER NOT NULL,
                student_id INTEGER NOT NULL,
                submittedAt DATETIME DEFAULT CURRENT_TIMESTAMP,
                fileUrls TEXT,
                text TEXT,
                plagiarismScore REAL,
                plagiarismReport TEXT,
                aiGrade REAL,
                aiFeedback TEXT,
                facultyGrade REAL,
                facultyFeedback TEXT,
                status TEXT DEFAULT 'submitted'
            )
        ");

        $this->connection->exec("
            CREATE TABLE IF NOT EXISTS class_sessions (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                institution_id INTEGER NULL,
                course_id INTEGER NOT NULL,
                faculty_id INTEGER NOT NULL,
                date DATETIME NOT NULL,
                startTime TEXT NOT NULL,
                endTime TEXT NOT NULL,
                room TEXT,
                type TEXT DEFAULT 'lecture',
                recordingUrl TEXT,
                transcriptUrl TEXT,
                aiSummary TEXT,
                attendanceOpen INTEGER DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");

        $this->connection->exec("
            CREATE TABLE IF NOT EXISTS attendance (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                institution_id INTEGER NULL,
                student_id INTEGER NOT NULL,
                course_id INTEGER NOT NULL,
                session_id INTEGER,
                date DATETIME NOT NULL,
                status TEXT NOT NULL,
                capturedVia TEXT NOT NULL,
                confidence REAL,
                markedBy INTEGER,
                location TEXT,
                remarks TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                UNIQUE(student_id, course_id, date)
            )
        ");

        $this->connection->exec("
            CREATE TABLE IF NOT EXISTS students (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                institution_id INTEGER NULL,
                user_id INTEGER NOT NULL UNIQUE,
                rollNumber TEXT NOT NULL,
                admissionNumber TEXT NOT NULL UNIQUE,
                department TEXT NOT NULL,
                program TEXT NOT NULL,
                semester INTEGER NOT NULL,
                year INTEGER NOT NULL,
                batch TEXT NOT NULL,
                section TEXT,
                cgpa REAL DEFAULT 0,
                totalCredits INTEGER DEFAULT 0,
                guardian_id INTEGER,
                hostel TEXT,
                transport TEXT,
                admissionDate DATETIME,
                status TEXT DEFAULT 'active',
                aiRiskScore REAL DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                UNIQUE(rollNumber, institution_id)
            )
        ");

        $this->connection->exec("
            CREATE TABLE IF NOT EXISTS faculty (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                institution_id INTEGER NULL,
                user_id INTEGER NOT NULL UNIQUE,
                employeeId TEXT NOT NULL UNIQUE,
                department TEXT NOT NULL,
                designation TEXT NOT NULL,
                specialization TEXT,
                qualification TEXT,
                joiningDate DATETIME,
                workloadHours INTEGER DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");

        $this->connection->exec("
            CREATE TABLE IF NOT EXISTS institutions (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                domain TEXT NOT NULL UNIQUE,
                address TEXT,
                logo TEXT,
                subscriptionPlan TEXT,
                settings TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");

        $this->connection->exec("
            CREATE TABLE IF NOT EXISTS library_books (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                institution_id INTEGER NULL,
                isbn TEXT NOT NULL UNIQUE,
                title TEXT NOT NULL,
                authors TEXT,
                publisher TEXT,
                year INTEGER,
                edition TEXT,
                categories TEXT,
                departments TEXT,
                totalCopies INTEGER NOT NULL,
                availableCopies INTEGER NOT NULL,
                location TEXT,
                digitalUrl TEXT,
                coverUrl TEXT,
                description TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");

        $this->connection->exec("
            CREATE TABLE IF NOT EXISTS book_issues (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                book_id INTEGER NOT NULL,
                student_id INTEGER NOT NULL,
                issuedAt DATETIME NOT NULL,
                dueDate DATETIME NOT NULL,
                returnedAt DATETIME,
                fine REAL DEFAULT 0
            )
        ");

        $this->connection->exec("
            CREATE TABLE IF NOT EXISTS results (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                institution_id INTEGER NULL,
                student_id INTEGER NOT NULL,
                academicYear TEXT NOT NULL,
                semester INTEGER NOT NULL,
                sgpa REAL,
                creditsEarned INTEGER,
                totalCredits INTEGER,
                result TEXT NOT NULL,
                publishedAt DATETIME,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                UNIQUE(student_id, academicYear, semester)
            )
        ");

        $this->connection->exec("
            CREATE TABLE IF NOT EXISTS result_subjects (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                result_id INTEGER NOT NULL,
                course_id INTEGER NOT NULL,
                internalMarks REAL,
                externalMarks REAL,
                totalMarks REAL,
                grade TEXT,
                gradePoints REAL,
                credits INTEGER,
                isArrear INTEGER DEFAULT 0,
                attemptNumber INTEGER DEFAULT 1
            )
        ");

        $this->connection->exec("
            CREATE TABLE IF NOT EXISTS timetables (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                institution_id INTEGER NULL,
                department TEXT NOT NULL,
                program TEXT NOT NULL,
                semester INTEGER NOT NULL,
                section TEXT NOT NULL,
                academicYear TEXT NOT NULL,
                schedule TEXT NOT NULL,
                generatedByAI INTEGER DEFAULT 0,
                effectiveFrom DATETIME,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                UNIQUE(department, program, semester, section, academicYear)
            )
        ");

        $this->connection->exec("
            CREATE TABLE IF NOT EXISTS fees (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                institution_id INTEGER NULL,
                student_id INTEGER NOT NULL,
                feeType TEXT NOT NULL,
                totalAmount REAL NOT NULL,
                paidAmount REAL DEFAULT 0,
                dueDate DATETIME NOT NULL,
                status TEXT DEFAULT 'unpaid',
                transactions TEXT,
                academicYear TEXT,
                semester INTEGER,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");

        $this->connection->exec("
            CREATE TABLE IF NOT EXISTS cms_items (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                type TEXT NOT NULL,
                title TEXT NOT NULL,
                content TEXT,
                imageUrl TEXT,
                videoUrl TEXT,
                actionUrl TEXT,
                isActive INTEGER DEFAULT 1,
                order_idx INTEGER DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");

        $this->connection->exec("
            CREATE TABLE IF NOT EXISTS proctoring_sessions (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                institution_id INTEGER NULL,
                student_id INTEGER NOT NULL,
                exam_id TEXT NOT NULL,
                startTime DATETIME NOT NULL,
                endTime DATETIME,
                logs TEXT,
                violationCount INTEGER DEFAULT 0,
                status TEXT DEFAULT 'active',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");

        // Insert a dummy user for testing
        $defaultPassword = password_hash('password', PASSWORD_BCRYPT);
        $stmt = $this->connection->prepare("INSERT INTO users (name, email, passwordHash, role) VALUES (?, ?, ?, ?)");
        $stmt->execute(['Admin User', 'admin@example.com', $defaultPassword, 'super_admin']);
    }

    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection(): PDO {
        return $this->connection;
    }
}
