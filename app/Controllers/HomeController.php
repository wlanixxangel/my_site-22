<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\ProductRepository;
use App\Repositories\UserRepository;

final class HomeController
{
    public function __construct(
        private UserRepository $users,
        private ProductRepository $products,
    ) {
    }

    public function index(): void
    {
        $users = $this->users->findAll();
        $products = $this->products->findAll();
        require APP_ROOT . '/app/Views/home/index.php';
    }
}
