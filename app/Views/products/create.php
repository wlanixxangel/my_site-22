<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><title>Добавить товар</title></head>
<body><a href="index.php">Назад к списку</a><hr><h1>Форма добавления нового товара</h1>
<?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?>
<form action="index.php?action=product-create" method="post"><label>Название товара:</label><br><input type="text" name="title" maxlength="255" required value="<?= e($title) ?>"><br><br><label>Цена:</label><br><input type="number" name="price" min="0" step="0.01" required value="<?= e($price) ?>"><br><br><input type="submit" value="Сохранить в БД"></form></body></html>
