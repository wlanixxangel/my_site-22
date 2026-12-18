<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><title>Пользователи</title></head>
<body>
<h1>Список студентов</h1>
<a href="index.php?action=user-create"><b>Добавить нового студента</b></a>
<hr>
<ul><?php foreach ($users as $user): ?><li><a href="index.php?action=user&id=<?= e($user->getId()) ?>"><?= e($user->getName()) ?></a> — <?= e($user->getEmail()) ?> | <a href="index.php?action=enrollments&user_id=<?= e($user->getId()) ?>">Записи на курсы</a></li><?php endforeach; ?></ul>
<p><a href="index.php">На главную</a> | <a href="index.php?action=courses">Каталог курсов</a></p>
</body></html>
