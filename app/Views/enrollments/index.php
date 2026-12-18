<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><title>Записи на курсы</title></head>
<body>
<a href="index.php?action=users">Назад к списку студентов</a><hr>
<?php if ($user === null): ?><h1>Пользователь не найден</h1><?php else: ?><h1>Записи на курсы: <?= e($user->getName()) ?></h1><?php if ($enrollments === []): ?><p>Записей пока нет.</p><?php else: ?><ul><?php foreach ($enrollments as $enrollment): $course = $coursesById[$enrollment->getCourseId()] ?? null; ?><li><?= $course ? e($course->getTitle()) : 'Курс удалён' ?> — <?= e($enrollment->getStatus()) ?>, <?= e($enrollment->getEnrolledAt() ?? 'дата не указана') ?></li><?php endforeach; ?></ul><?php endif; ?><?php endif; ?>
</body></html>
