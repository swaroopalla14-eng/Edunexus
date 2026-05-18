<?php
// Register all application routes here

use App\Modules\Auth\AuthController;
use App\Modules\Users\UserController;
use App\Modules\Courses\CourseController;

/** @var \App\Router $router */

// Health check route
$router->get('/api/health', function() {
    header('Content-Type: application/json');
    echo json_encode(["status" => "ok", "message" => "PHP Backend is running"]);
});

// User API Routes
$router->get('/api/users', [UserController::class, 'getAll']);
$router->get('/api/users/:id', [UserController::class, 'getById']);
$router->post('/api/users', [UserController::class, 'create']);
$router->delete('/api/users/:id', [UserController::class, 'delete']);

// Course API Routes
$router->get('/api/courses', [CourseController::class, 'getAll']);
$router->get('/api/courses/:id', [CourseController::class, 'getById']);
$router->post('/api/courses', [CourseController::class, 'create']);
$router->delete('/api/courses/:id', [CourseController::class, 'delete']);

// Assignment API Routes
use App\Modules\Assignments\AssignmentController;
$router->get('/api/assignments', [AssignmentController::class, 'getAll']);
$router->get('/api/assignments/:id', [AssignmentController::class, 'getById']);
$router->post('/api/assignments', [AssignmentController::class, 'create']);
$router->post('/api/assignments/:id/submit', [AssignmentController::class, 'submit']);

// ClassSession & Attendance Routes
use App\Modules\ClassSessions\ClassSessionController;
use App\Modules\Attendance\AttendanceController;
$router->get('/api/sessions', [ClassSessionController::class, 'getAll']);
$router->post('/api/sessions', [ClassSessionController::class, 'create']);
$router->get('/api/attendance/student/:id', [AttendanceController::class, 'getStudentAttendance']);
$router->post('/api/attendance', [AttendanceController::class, 'mark']);

// Students & Faculty Routes
use App\Modules\Students\StudentController;
use App\Modules\Faculty\FacultyController;
$router->get('/api/students', [StudentController::class, 'getAll']);
$router->get('/api/students/:id', [StudentController::class, 'getById']);
$router->post('/api/students', [StudentController::class, 'create']);
$router->get('/api/faculty', [FacultyController::class, 'getAll']);
$router->get('/api/faculty/:id', [FacultyController::class, 'getById']);
$router->post('/api/faculty', [FacultyController::class, 'create']);

// Institutions & Library Routes
use App\Modules\Institutions\InstitutionController;
use App\Modules\Library\LibraryController;
$router->get('/api/institutions', [InstitutionController::class, 'getAll']);
$router->get('/api/institutions/:id', [InstitutionController::class, 'getById']);
$router->post('/api/institutions', [InstitutionController::class, 'create']);
$router->get('/api/library', [LibraryController::class, 'getAllBooks']);
$router->post('/api/library', [LibraryController::class, 'create']);
$router->post('/api/library/issue', [LibraryController::class, 'issueBook']);

// Results & Timetable Routes
use App\Modules\Results\ResultController;
use App\Modules\Timetable\TimetableController;
$router->get('/api/results/student/:id', [ResultController::class, 'getStudentResults']);
$router->post('/api/results', [ResultController::class, 'create']);
$router->get('/api/timetables', [TimetableController::class, 'getTimetable']);
$router->post('/api/timetables', [TimetableController::class, 'create']);

// CMS & Finance Routes
use App\Modules\Cms\CmsController;
use App\Modules\Finance\FinanceController;
$router->get('/api/cms', [CmsController::class, 'getAllActive']);
$router->post('/api/cms', [CmsController::class, 'create']);
$router->get('/api/finance/student/:id', [FinanceController::class, 'getStudentFees']);
$router->post('/api/finance/fee', [FinanceController::class, 'generateFee']);
$router->post('/api/finance/fee/:id/pay', [FinanceController::class, 'recordPayment']);

// Mail & Proctoring Routes
use App\Modules\Mail\MailController;
use App\Modules\Proctoring\ProctoringController;
$router->post('/api/mail/send', [MailController::class, 'send']);
$router->post('/api/proctoring/start', [ProctoringController::class, 'startSession']);
$router->post('/api/proctoring/session/:id/violation', [ProctoringController::class, 'logViolation']);

// View Routes (HTML)
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'handleLogin']);
$router->get('/dashboard', [UserController::class, 'dashboard']);

$router->get('/', function() {
    require __DIR__ . '/views/home.php';
});
