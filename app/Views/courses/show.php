<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><title>Курс</title></head>
<body>
<a href="index.php?action=courses">Назад к курсам</a><hr>
<?php if ($course === null): ?><h1>Курс не найден</h1><?php else: ?><h1><?= e($course->getTitle()) ?></h1><p><?= nl2br(e($course->getDescription() ?? 'Описание не добавлено.')) ?></p><p><b>Стоимость:</b> <?= e(number_format($course->getPrice(), 2, ',', ' ')) ?> руб.</p><?php if ($course->getCreatedAt() !== null): ?><p><b>Создан:</b> <?= e($course->getCreatedAt()) ?></p><?php endif; ?><p><a href="index.php?action=enroll&course_id=<?= e($course->getId()) ?>">Записать пользователя на курс</a></p><?php endif; ?>
</body></html>
