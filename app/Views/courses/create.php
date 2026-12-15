<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Новый курс — <?= e(APP_NAME) ?></title><link rel="stylesheet" href="assets/css/style.css"></head>
<body><header><a class="brand" href="index.php">Students MVC</a><nav><a href="index.php">Курсы</a><a href="index.php?action=users">Пользователи</a></nav></header><main><p class="eyebrow">КАТАЛОГ</p><h1>Добавить курс</h1>
<?php foreach ($errors as $error): ?><p class="alert"><?= e($error) ?></p><?php endforeach; ?><form class="panel form" method="post" action="index.php?action=course-create"><label>Название<input name="title" maxlength="120" required value="<?= e($title) ?>"></label><label>Описание<textarea name="description"><?= e($description) ?></textarea></label><label>Стоимость, ₽<input name="price" type="number" min="0" step="0.01" required value="<?= e($price) ?>"></label><div class="actions"><button class="button" type="submit">Сохранить курс</button><a class="text-link" href="index.php">Отмена</a></div></form>
</main></body></html>
