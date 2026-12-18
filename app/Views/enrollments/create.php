<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><title>Записать на курс</title></head>
<body>
<a href="index.php?action=course&id=<?= e($course->getId()) ?>">Назад к курсу</a><hr><h1>Записать пользователя на курс: <?= e($course->getTitle()) ?></h1>
<?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?>
<?php if ($users === []): ?><p>Сначала добавьте пользователя.</p><a href="index.php?action=user-create">Добавить пользователя</a><?php else: ?><form method="post" action="index.php?action=enroll&amp;course_id=<?= e($course->getId()) ?>"><label>Пользователь:</label><br><select name="user_id" required><?php foreach ($users as $userOption): ?><option value="<?= e($userOption->getId()) ?>" <?= $selectedUserId === $userOption->getId() ? 'selected' : '' ?>><?= e($userOption->getName()) ?> — <?= e($userOption->getEmail()) ?></option><?php endforeach; ?></select><br><br><input type="submit" value="Записать на курс"></form><?php endif; ?>
</body></html>
