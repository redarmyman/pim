<?php

declare(strict_types=1);

namespace App\Application\Validator;

use App\Application\Repository\ProductRepositoryInterface;
use App\Domain\Product;
use Symfony\Component\DependencyInjection\Attribute\AsTaggedItem;

#[AsTaggedItem]
final readonly class EditProductSkuValidator implements SimpleUpdateProductValidatorInterface
{
    public function __construct(private ProductRepositoryInterface $repository)
    {
    }

    public function validate(Product $product): void
    {
        $found = $this->repository->getActiveProductBySku($product->sku);
        if ($found && $product->id !== $found->id) {
            throw new \RuntimeException('Another active product with SKU "' . $product->sku . '" already exists');
        }
    }
}
