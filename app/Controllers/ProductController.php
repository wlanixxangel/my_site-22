<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\ProductRepository;

final class ProductController
{
    public function __construct(private ProductRepository $products)
    {
    }

    public function index(): void
    {
        $products = $this->products->findAll();
        require APP_ROOT . '/app/Views/products/index.php';
    }

    public function show(int $id): void
    {
        $product = $this->products->findById($id);
        if ($product === null) {
            http_response_code(404);
        }
        require APP_ROOT . '/app/Views/products/show.php';
    }

    public function create(): void
    {
        $errors = [];
        $title = '';
        $price = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim((string) ($_POST['title'] ?? ''));
            $price = trim((string) ($_POST['price'] ?? ''));
            if ($title === '' || mb_strlen($title) > 255) {
                $errors[] = 'Введите название товара длиной не более 255 символов.';
            }
            if ($price === '' || !is_numeric($price) || (float) $price < 0) {
                $errors[] = 'Введите стоимость 0 или больше.';
            }
            if ($errors === []) {
                $id = $this->products->create($title, (float) $price);
                header('Location: index.php?action=product&id=' . $id);
                exit;
            }
        }
        require APP_ROOT . '/app/Views/products/create.php';
    }
}
