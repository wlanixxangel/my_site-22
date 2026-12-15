<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\CourseRepository;
use App\Repositories\EnrollmentRepository;
use App\Repositories\UserRepository;
use InvalidArgumentException;

final class EnrollmentController
{
    public function __construct(
        private EnrollmentRepository $enrollments,
        private UserRepository $users,
        private CourseRepository $courses,
    ) {
    }

    public function index(int $userId): void
    {
        $user = $this->users->findById($userId);
        if ($user === null) {
            http_response_code(404);
            $enrollments = [];
            $coursesById = [];
            require APP_ROOT . '/app/Views/enrollments/index.php';
            return;
        }

        $enrollments = $this->enrollments->findByUserId($userId);
        $coursesById = [];
        foreach ($enrollments as $enrollment) {
            $course = $this->courses->findById($enrollment->getCourseId());
            if ($course !== null) {
                $coursesById[$course->getId()] = $course;
            }
        }
        require APP_ROOT . '/app/Views/enrollments/index.php';
    }

    public function create(int $courseId): void
    {
        $course = $this->courses->findById($courseId);
        if ($course === null) {
            http_response_code(404);
            echo 'Курс не найден';
            return;
        }

        $users = $this->users->findAll();
        $errors = [];
        $selectedUserId = (int) ($_POST['user_id'] ?? 0);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->enrollments->create($selectedUserId, $courseId);
                header('Location: index.php?action=enrollments&user_id=' . $selectedUserId);
                exit;
            } catch (InvalidArgumentException $exception) {
                $errors[] = $exception->getMessage();
            }
        }

        require APP_ROOT . '/app/Views/enrollments/create.php';
    }
}
