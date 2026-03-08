<?php

declare(strict_types=1);

namespace App\Application\Command;

use App\Application\Repository\ProductRepositoryInterface;
use App\Application\Validator\UpdateProductValidator;
use App\Domain\Event\ProductPriceChangedEvent;
use App\Domain\Product;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

class UpdateProductCommand
{
    public function __construct(
        private UpdateProductValidator $validator,
        private ProductRepositoryInterface $repository,
        private EventDispatcherInterface $eventDispatcher,
    ) {
    }

    public function update(Product $product): void
    {
        $this->validator->validate($product);

        $oldProduct = $this->repository->getProductById($product->id);

        $this->repository->updateProduct($product);

        if ($oldProduct->price !== $product->price) {
            $this->eventDispatcher->dispatch(new ProductPriceChangedEvent($product->id, $oldProduct->price, $product->price));
        }
    }
}

