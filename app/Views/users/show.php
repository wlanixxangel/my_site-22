<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><title>Профиль студента</title></head>
<body>
<a href="index.php">Назад к списку</a><hr>
<?php if ($user === null): ?><h1>Пользователь не найден</h1><?php else: ?><h1>Карточка студента</h1><p><b>ID:</b> <?= e($user->getId()) ?></p><p><b>Имя:</b> <?= e($user->getName()) ?></p><p><b>Email:</b> <?= e($user->getEmail()) ?></p><p><a href="index.php?action=enrollments&user_id=<?= e($user->getId()) ?>">Записи пользователя на курсы</a></p><?php endif; ?>
</body></html>
