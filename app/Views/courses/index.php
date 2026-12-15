<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Курсы — <?= e(APP_NAME) ?></title><link rel="stylesheet" href="assets/css/style.css"></head>
<body><header><a class="brand" href="index.php">Students MVC</a><nav><a href="index.php">Курсы</a><a href="index.php?action=users">Пользователи</a></nav></header><main>
<div class="page-heading"><div><p class="eyebrow">КАТАЛОГ</p><h1>Учебные курсы</h1></div><a class="button" href="index.php?action=course-create">Добавить курс</a></div>
<?php if ($courses === []): ?><section class="panel empty">Пока нет курсов. Добавьте курс или выполните SQL-файл database/02_sample_data.sql.</section><?php else: ?><section class="cards">
<?php foreach ($courses as $course): ?><article class="card"><p class="eyebrow">КУРС #<?= e($course->getId()) ?></p><h2><a href="index.php?action=course&id=<?= e($course->getId()) ?>"><?= e($course->getTitle()) ?></a></h2><p><?= e($course->getDescription() ?? 'Описание пока не добавлено.') ?></p><p class="course-price"><?= e(number_format($course->getPrice(), 2, ',', ' ')) ?> ₽</p><a class="text-link" href="index.php?action=course&id=<?= e($course->getId()) ?>">Подробнее →</a></article><?php endforeach; ?>
</section><?php endif; ?></main></body></html>
