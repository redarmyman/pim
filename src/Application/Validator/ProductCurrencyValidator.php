<?php

declare(strict_types=1);

namespace App\Application\Validator;

use App\Application\Repository\ProductRepositoryInterface;
use App\Domain\Product;
use Symfony\Component\DependencyInjection\Attribute\AsTaggedItem;

#[AsTaggedItem]
final readonly class ProductCurrencyValidator implements SimpleAddProductValidatorInterface, SimpleUpdateProductValidatorInterface
{
    public function __construct(private ProductRepositoryInterface $repository)
    {
    }

    public function validate(Product $product): void
    {
        if (!in_array($product->currency, ['PLN', 'EUR', 'USD'])) {
            throw new \RuntimeException('Currency ' . $product->currency . ' is not allowed');
        }
    }
}
