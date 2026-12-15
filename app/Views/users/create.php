<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Новый пользователь — <?= e(APP_NAME) ?></title><link rel="stylesheet" href="assets/css/style.css"></head>
<body><header><a class="brand" href="index.php">Students MVC</a><nav><a href="index.php">Курсы</a><a href="index.php?action=users">Пользователи</a></nav></header><main><p class="eyebrow">ПОЛЬЗОВАТЕЛИ</p><h1>Добавить пользователя</h1>
<?php foreach ($errors as $error): ?><p class="alert"><?= e($error) ?></p><?php endforeach; ?><form class="panel form" method="post" action="index.php?action=user-create"><label>Имя<input name="name" maxlength="50" required value="<?= e($name) ?>"></label><label>Email<input name="email" type="email" maxlength="50" required value="<?= e($email) ?>"></label><div class="actions"><button class="button" type="submit">Сохранить</button><a class="text-link" href="index.php?action=users">Отмена</a></div></form>
</main></body></html>
