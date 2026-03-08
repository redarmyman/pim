<?php

declare(strict_types=1);

namespace App\Application\Validator;

use App\Domain\Product;
use Symfony\Component\DependencyInjection\Attribute\AsTaggedItem;

#[AsTaggedItem]
final readonly class ProductPriceValidator implements SimpleAddProductValidatorInterface, SimpleUpdateProductValidatorInterface
{
    public function validate(Product $product): void
    {
        if ($product->price < 0) {
            throw new \RuntimeException('Product price cannot be lower than 0');
	}
    }
}
