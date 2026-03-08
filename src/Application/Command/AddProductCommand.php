<?php

declare(strict_types=1);

namespace App\Application\Command;

use App\Application\Repository\ProductRepositoryInterface;
use App\Application\Validator\AddProductValidator;
use App\Domain\Product;

class AddProductCommand
{
    public function __construct(
        private AddProductValidator $validator,
        private ProductRepositoryInterface $repository,
    ) {
    }

    public function add(Product $product): void
    {
        $this->validator->validate($product);

        $this->repository->addProduct($product);
    }
}

