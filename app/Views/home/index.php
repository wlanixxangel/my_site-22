<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><title>Главная страница</title></head>
<body>
    <h1>Список студентов</h1>
    <a href="index.php?action=user-create"><b>Добавить нового студента</b></a>
    <hr>
    <ul>
        <?php foreach ($users as $user): ?>
            <li><a href="index.php?action=user&id=<?= e($user->getId()) ?>"><?= e($user->getName()) ?></a></li>
        <?php endforeach; ?>
    </ul>
    <h2>Список продуктов</h2>
    <a href="index.php?action=product-create"><b>Добавить новый товар</b></a>
    <ul>
        <?php foreach ($products as $product): ?>
            <li><a href="index.php?action=product&id=<?= e($product->getId()) ?>"><?= e($product->getTitle()) ?></a></li>
        <?php endforeach; ?>
    </ul>
    <h2>Учебные курсы</h2>
    <a href="index.php?action=courses">Открыть каталог курсов</a>
</body>
</html>
