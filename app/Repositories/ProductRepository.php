<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\Product;
use PDO;

final class ProductRepository
{
    public function __construct(private PDO $pdo) {}

    public function findAll(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM products ORDER BY id DESC');
        return array_map(
            static fn(array $row): Product => Product::fromArray($row),
            $stmt->fetchAll()
        );
    }

    /** @param int[] $ids */
    public function findByIds(array $ids): array
    {
        if (empty($ids)) {
            return [];
        }

        $ids = array_values(array_map('intval', $ids));
        $placeholders = implode(',', array_fill(0, count($ids), '?'));

        $stmt = $this->pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
        $stmt->execute($ids);

        return array_map(
            static fn(array $row): Product => Product::fromArray($row),
            $stmt->fetchAll()
        );
    }

    public function create(Product $product): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO products (title, description, price, image, category) 
             VALUES (:title, :description, :price, :image, :category)'
        );
        $stmt->execute([
            'title'       => $product->getTitle(),
            'description' => $product->getDescription(),
            'price'       => $product->getPrice(),
            'image'       => $product->getImage(),
            'category'    => $product->getCategory(),
        ]);

        return (int)$this->pdo->lastInsertId();
    }
}
