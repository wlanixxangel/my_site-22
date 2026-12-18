<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><title>Добавить студента</title></head>
<body>
<a href="index.php">Назад к списку</a><hr><h1>Форма добавления нового студента</h1>
<?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?>
<form action="index.php?action=user-create" method="post"><label>Имя студента:</label><br><input type="text" name="name" maxlength="50" required value="<?= e($name) ?>"><br><br><label>Email:</label><br><input type="email" name="email" maxlength="50" required value="<?= e($email) ?>"><br><br><input type="submit" value="Сохранить в БД"></form>
</body></html>
