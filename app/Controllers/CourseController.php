<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\CourseRepository;

final class CourseController
{
    public function __construct(private CourseRepository $courses)
    {
    }

    public function index(): void
    {
        $courses = $this->courses->findAll();
        require APP_ROOT . '/app/Views/courses/index.php';
    }

    public function show(int $id): void
    {
        $course = $this->courses->findById($id);
        if ($course === null) {
            http_response_code(404);
        }
        require APP_ROOT . '/app/Views/courses/show.php';
    }

    public function create(): void
    {
        $errors = [];
        $title = '';
        $description = '';
        $price = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim((string) ($_POST['title'] ?? ''));
            $description = trim((string) ($_POST['description'] ?? ''));
            $price = trim((string) ($_POST['price'] ?? ''));
            if ($title === '' || mb_strlen($title) > 120) {
                $errors[] = 'Введите название курса длиной не более 120 символов.';
            }
            if (mb_strlen($description) > 10000) {
                $errors[] = 'Описание слишком длинное.';
            }
            if ($price === '' || !is_numeric($price) || (float) $price < 0) {
                $errors[] = 'Введите стоимость 0 или больше.';
            }
            if ($errors === []) {
                $id = $this->courses->create(
                    $title,
                    $description === '' ? null : $description,
                    (float) $price,
                );
                header('Location: index.php?action=course&id=' . $id);
                exit;
            }
        }

        require APP_ROOT . '/app/Views/courses/create.php';
    }
}
