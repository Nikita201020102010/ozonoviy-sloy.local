<?php
declare(strict_types=1);

namespace App\Models;

final class Product
{
    public function __construct(
        private ?int $id,
        private string $title,
        private string $description,
        private float $price,
        private string $image = 'no-image.png',
        private string $category = ''
    ) {}

    public static function fromArray(array $row): self
    {
        return new self(
            isset($row['id']) ? (int)$row['id'] : null,
            (string)$row['title'],
            (string)($row['description'] ?? ''),
            (float)$row['price'],
            (string)($row['image'] ?? 'no-image.png'),
            (string)($row['category'] ?? '')
        );
    }

    public function getId(): ?int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getDescription(): string { return $this->description; }
    public function getPrice(): float { return $this->price; }
    public function getImage(): string { return $this->image; }
    public function getCategory(): string { return $this->category; }

    public function getImageUrl(): string
    {
        return str_starts_with($this->image, 'assets/')
            ? '/' . $this->image
            : '/assets/img/products/' . $this->image;
    }
}