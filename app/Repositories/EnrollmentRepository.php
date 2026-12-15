<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\Enrollment;
use InvalidArgumentException;
use PDO;

final class EnrollmentRepository
{
    private const STATUSES = ['active', 'completed', 'cancelled'];

    public function __construct(private PDO $pdo)
    {
    }

    public function create(int $userId, int $courseId): int
    {
        if (!$this->exists('users', $userId)) {
            throw new InvalidArgumentException('Пользователь не найден.');
        }
        if (!$this->exists('courses', $courseId)) {
            throw new InvalidArgumentException('Курс не найден.');
        }

        $existing = $this->pdo->prepare(
            'SELECT id FROM enrollments WHERE user_id = :user_id AND course_id = :course_id'
        );
        $existing->execute(['user_id' => $userId, 'course_id' => $courseId]);
        $existingId = $existing->fetchColumn();
        if ($existingId !== false) {
            return (int) $existingId;
        }

        try {
            $stmt = $this->pdo->prepare(
                'INSERT INTO enrollments (user_id, course_id) VALUES (:user_id, :course_id)'
            );
            $stmt->execute(['user_id' => $userId, 'course_id' => $courseId]);
            return (int) $this->pdo->lastInsertId();
        } catch (\PDOException $exception) {
            // Handle a concurrent duplicate insert without hiding unrelated DB errors.
            if ($exception->getCode() !== '23000') {
                throw $exception;
            }
            $existing->execute(['user_id' => $userId, 'course_id' => $courseId]);
            $existingId = $existing->fetchColumn();
            if ($existingId !== false) {
                return (int) $existingId;
            }
            throw $exception;
        }
    }

    public function findById(int $id): ?Enrollment
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, user_id, course_id, enrolled_at, status FROM enrollments WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : Enrollment::fromArray($row);
    }

    /** @return Enrollment[] */
    public function findByUserId(int $userId): array
    {
        return $this->findMany('user_id', $userId);
    }

    /** @return Enrollment[] */
    public function findByCourseId(int $courseId): array
    {
        return $this->findMany('course_id', $courseId);
    }

    public function updateStatus(int $id, string $status): bool
    {
        if (!in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException('Недопустимый статус записи.');
        }
        $stmt = $this->pdo->prepare('UPDATE enrollments SET status = :status WHERE id = :id');
        $stmt->execute(['id' => $id, 'status' => $status]);
        return $stmt->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM enrollments WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }

    private function exists(string $table, int $id): bool
    {
        // The table name comes only from the fixed internal call sites above.
        $stmt = $this->pdo->prepare("SELECT id FROM {$table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetchColumn() !== false;
    }

    /** @return Enrollment[] */
    private function findMany(string $column, int $value): array
    {
        // The column name comes only from the fixed internal call sites above.
        $stmt = $this->pdo->prepare(
            "SELECT id, user_id, course_id, enrolled_at, status FROM enrollments WHERE {$column} = :value ORDER BY id DESC"
        );
        $stmt->execute(['value' => $value]);
        return array_map(
            static fn(array $row): Enrollment => Enrollment::fromArray($row),
            $stmt->fetchAll(),
        );
    }
}
