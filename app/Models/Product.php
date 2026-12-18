<?php
declare(strict_types=1);

namespace App\Models;

final class Product
{
    public function __construct(
        private ?int $id,
        private string $title,
        private float $price,
    ) {
    }

    public static function fromArray(array $row): self
    {
        return new self((int) $row['id'], (string) $row['title'], (float) $row['price']);
    }

    public function getId(): ?int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getPrice(): float { return $this->price; }
}
