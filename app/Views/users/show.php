<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Пользователь — <?= e(APP_NAME) ?></title><link rel="stylesheet" href="assets/css/style.css"></head>
<body><header><a class="brand" href="index.php">Students MVC</a><nav><a href="index.php">Курсы</a><a href="index.php?action=users">Пользователи</a></nav></header><main>
<?php if ($user === null): ?><section class="panel"><p class="eyebrow">404</p><h1>Пользователь не найден</h1><a class="text-link" href="index.php?action=users">Вернуться к списку</a></section><?php else: ?><p class="eyebrow">ПОЛЬЗОВАТЕЛЬ #<?= e($user->getId()) ?></p><h1><?= e($user->getName()) ?></h1><section class="panel details"><p><strong>Email</strong><span><?= e($user->getEmail()) ?></span></p><p><strong>ID</strong><span><?= e($user->getId()) ?></span></p></section><p><a class="text-link" href="index.php?action=enrollments&user_id=<?= e($user->getId()) ?>">Посмотреть записи на курсы →</a></p><p><a class="text-link" href="index.php?action=users">← Все пользователи</a></p><?php endif; ?>
</main></body></html>
