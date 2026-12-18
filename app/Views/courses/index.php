<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><title>Каталог курсов</title></head>
<body>
<a href="index.php">На главную</a><hr><h1>Список учебных курсов</h1><a href="index.php?action=course-create"><b>Добавить курс</b></a>
<?php if ($courses === []): ?><p>Курсов пока нет.</p><?php else: ?><ul><?php foreach ($courses as $course): ?><li><a href="index.php?action=course&id=<?= e($course->getId()) ?>"><?= e($course->getTitle()) ?></a> — <?= e(number_format($course->getPrice(), 2, ',', ' ')) ?> руб.</li><?php endforeach; ?></ul><?php endif; ?>
</body></html>
