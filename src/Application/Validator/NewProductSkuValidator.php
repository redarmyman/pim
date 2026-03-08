<?php

declare(strict_types=1);

namespace App\Application\Validator;

use App\Application\Repository\ProductRepositoryInterface;
use App\Domain\Product;
use Symfony\Component\DependencyInjection\Attribute\AsTaggedItem;

#[AsTaggedItem]
final readonly class NewProductSkuValidator implements SimpleAddProductValidatorInterface
{
    public function __construct(private ProductRepositoryInterface $repository)
    {
    }

    public function validate(Product $product): void
    {
        $product = $this->repository->getActiveProductBySku($product->sku);
        if ($product) {
            throw new \RuntimeException('Active product with SKU ' . $product->sku . ' already exists');
        }
    }
}
