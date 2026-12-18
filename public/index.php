<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/core.php';

use App\Controllers\UserController;
use App\Controllers\CourseController;
use App\Controllers\EnrollmentController;
use App\Controllers\HomeController;
use App\Controllers\ProductController;
use App\Repositories\CourseRepository;
use App\Repositories\EnrollmentRepository;
use App\Repositories\ProductRepository;
use App\Repositories\UserRepository;

$userRepository = new UserRepository($pdo);
$courseRepository = new CourseRepository($pdo);
$enrollmentRepository = new EnrollmentRepository($pdo);
$productRepository = new ProductRepository($pdo);
$userController = new UserController($userRepository);
$courseController = new CourseController($courseRepository);
$homeController = new HomeController($userRepository, $productRepository);
$productController = new ProductController($productRepository);
$enrollmentController = new EnrollmentController(
    $enrollmentRepository,
    $userRepository,
    $courseRepository,
);
$action = (string) ($_GET['action'] ?? 'home');

switch ($action) {
    case 'home':
        $homeController->index();
        break;
    case 'courses':
        $courseController->index();
        break;
    case 'course':
        $courseController->show(max(0, (int) ($_GET['id'] ?? 0)));
        break;
    case 'course-create':
        $courseController->create();
        break;
    case 'products':
        $productController->index();
        break;
    case 'product':
        $productController->show(max(0, (int) ($_GET['id'] ?? 0)));
        break;
    case 'product-create':
        $productController->create();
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
