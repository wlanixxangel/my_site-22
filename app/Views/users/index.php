<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Пользователи — <?= e(APP_NAME) ?></title><link rel="stylesheet" href="assets/css/style.css"></head>
<body><header><a class="brand" href="index.php">Students MVC</a><nav><a href="index.php">Курсы</a><a href="index.php?action=users">Пользователи</a></nav></header>
<main><div class="page-heading"><div><p class="eyebrow">УЧЕБНЫЙ ПРОЕКТ</p><h1>Пользователи</h1></div><a class="button" href="index.php?action=user-create">Добавить пользователя</a></div>
<?php if ($users === []): ?><section class="panel empty">Пока нет пользователей. Добавьте первую запись.</section><?php else: ?><section class="cards">
<?php foreach ($users as $user): ?><article class="card"><p class="eyebrow">ПОЛЬЗОВАТЕЛЬ #<?= e($user->getId()) ?></p><h2><a href="index.php?action=user&id=<?= e($user->getId()) ?>"><?= e($user->getName()) ?></a></h2><p><?= e($user->getEmail()) ?></p><a class="text-link" href="index.php?action=enrollments&user_id=<?= e($user->getId()) ?>">Записи на курсы →</a></article><?php endforeach; ?>
</section><?php endif; ?></main></body></html>
