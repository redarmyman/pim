<?php

declare(strict_types=1);

namespace App\Application\Queries;

use App\Application\Repository\ProductRepositoryInterface;
use App\Domain\ProductWithPriceHistory;

final readonly class GetProductQuery
{
    public function __construct(
        private ProductRepositoryInterface $repository
    ) {
    }

    public function get(int $id): ProductWithPriceHistory
    {
        return $this->repository->getProductWithPriceHistoryById($id);
    }
}

