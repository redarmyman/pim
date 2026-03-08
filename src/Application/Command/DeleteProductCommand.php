<?php

declare(strict_types=1);

namespace App\Application\Command;

use App\Application\Repository\ProductRepositoryInterface;

class DeleteProductCommand
{
    public function __construct(
        private ProductRepositoryInterface $repository,
    ) {
    }

    public function delete(int $id): void
    {
        $this->repository->deleteProduct($id);
    }
}

