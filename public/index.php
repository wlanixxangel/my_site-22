<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/core.php';

use App\Controllers\UserController;
use App\Repositories\UserRepository;

$userController = new UserController(new UserRepository($pdo));
$action = (string) ($_GET['action'] ?? 'courses');

switch ($action) {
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
