<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><title>Список товаров</title></head>
<body><h1>Список продуктов</h1><a href="index.php?action=product-create">Добавить новый товар</a><hr>
<ul><?php foreach ($products as $product): ?><li><a href="index.php?action=product&id=<?= e($product->getId()) ?>"><?= e($product->getTitle()) ?></a> — <?= e($product->getPrice()) ?></li><?php endforeach; ?></ul>
<a href="index.php">На главную</a></body></html>
