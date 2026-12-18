<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><title>Добавить курс</title></head>
<body>
<a href="index.php?action=courses">Назад к курсам</a><hr><h1>Форма добавления курса</h1>
<?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?>
<form method="post" action="index.php?action=course-create"><label>Название курса:</label><br><input name="title" maxlength="120" required value="<?= e($title) ?>"><br><br><label>Описание:</label><br><textarea name="description"><?= e($description) ?></textarea><br><br><label>Стоимость:</label><br><input name="price" type="number" min="0" step="0.01" required value="<?= e($price) ?>"><br><br><input type="submit" value="Сохранить курс"></form>
</body></html>
