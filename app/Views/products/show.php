<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><title>Карточка товара</title></head>
<body><?php if ($product === null): ?><h1>Товар не найден</h1><?php else: ?><a href="index.php">На главную</a><hr><h1>Карточка товара</h1><p><b>ID:</b> <?= e($product->getId()) ?></p><p><b>Название:</b> <?= e($product->getTitle()) ?></p><p><b>Цена:</b> <?= e($product->getPrice()) ?></p><?php endif; ?></body></html>
