<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/core.php';

use App\Controllers\UserController;
use App\Controllers\CourseController;
use App\Controllers\EnrollmentController;
use App\Repositories\CourseRepository;
use App\Repositories\EnrollmentRepository;
use App\Repositories\UserRepository;

$userRepository = new UserRepository($pdo);
$courseRepository = new CourseRepository($pdo);
$enrollmentRepository = new EnrollmentRepository($pdo);
$userController = new UserController($userRepository);
$courseController = new CourseController($courseRepository);
$enrollmentController = new EnrollmentController(
    $enrollmentRepository,
    $userRepository,
    $courseRepository,
);
$action = (string) ($_GET['action'] ?? 'courses');

switch ($action) {
    case 'courses':
        $courseController->index();
        break;
    case 'course':
        $courseController->show(max(0, (int) ($_GET['id'] ?? 0)));
        break;
    case 'course-create':
        $courseController->create();
        break;
    case 'enrollments':
        $enrollmentController->index(max(0, (int) ($_GET['user_id'] ?? 0)));
        break;
    case 'enroll':
        $enrollmentController->create(max(0, (int) ($_GET['course_id'] ?? 0)));
        break;
    case 'users':
        $userController->index();
        break;
    case 'user':
        $userController->show(max(0, (int) ($_GET['id'] ?? 0)));
        break;
    case 'user-create':
        $userController->create();
        break;
    default:
        http_response_code(404);
        echo 'Страница не найдена';
}
