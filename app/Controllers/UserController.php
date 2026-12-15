<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\UserRepository;

final class UserController
{
    public function __construct(private UserRepository $users)
    {
    }

    public function index(): void
    {
        $users = $this->users->findAll();
        require APP_ROOT . '/app/Views/users/index.php';
    }

    public function show(int $id): void
    {
        $user = $this->users->findById($id);
        if ($user === null) {
            http_response_code(404);
        }
        require APP_ROOT . '/app/Views/users/show.php';
    }

    public function create(): void
    {
        $errors = [];
        $name = '';
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim((string) ($_POST['name'] ?? ''));
            $email = trim((string) ($_POST['email'] ?? ''));
            if ($name === '' || mb_strlen($name) > 50) {
                $errors[] = 'Введите имя длиной не более 50 символов.';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 50) {
                $errors[] = 'Введите корректный email длиной не более 50 символов.';
            }
            if ($errors === []) {
                $this->users->create($name, $email);
                header('Location: index.php?action=users');
                exit;
            }
        }

        require APP_ROOT . '/app/Views/users/create.php';
    }
}
