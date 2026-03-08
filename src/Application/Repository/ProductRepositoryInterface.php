<?php

declare(strict_types=1);

namespace App\Application\Repository;

use App\Domain\Product;
use App\Domain\ProductWithPriceHistory;

interface ProductRepositoryInterface
{
    public function getAllProducts(?string $status): array;
    public function getProductById(int $id): ?Product;
    public function getProductWithPriceHistoryById(int $id): ?ProductWithPriceHistory;
    public function getActiveProductBySku(string $sku): ?Product;
    public function addProduct(Product $product): void;
    public function updateProduct(Product $product): void;
    public function deleteProduct(int $id): void;
}

