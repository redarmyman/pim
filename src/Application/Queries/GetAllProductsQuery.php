<?php

declare(strict_types=1);

namespace App\Application\Queries;

use App\Application\Repository\ProductRepositoryInterface;

final readonly class GetAllProductsQuery
{
    public function __construct(
        private ProductRepositoryInterface $repository
    ) {
    }

    public function get(?string $status = null): array
    {
        return $this->repository->getAllProducts($status);
    }
}

