<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\Product;
use PDO;

final class ProductRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    /** @return Product[] */
    public function findAll(): array
    {
        $rows = $this->pdo->query('SELECT id, title, price FROM products ORDER BY id DESC')->fetchAll();
        return array_map(static fn(array $row): Product => Product::fromArray($row), $rows);
    }

    public function findById(int $id): ?Product
    {
        $stmt = $this->pdo->prepare('SELECT id, title, price FROM products WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : Product::fromArray($row);
    }

    public function create(string $title, float $price): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO products (title, price) VALUES (:title, :price)');
        $stmt->execute(['title' => $title, 'price' => $price]);
        return (int) $this->pdo->lastInsertId();
    }
}
