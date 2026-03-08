<?php

declare(strict_types=1);

namespace App\Application\Validator;

use App\Domain\Product;
use Symfony\Component\DependencyInjection\Attribute\TaggedIterator;

class UpdateProductValidator
{
    public function __construct(
        #[TaggedIterator(SimpleUpdateProductValidatorInterface::class, indexAttribute: 'index')]
        private readonly iterable $validators
    ) {
    }

    public function validate(Product $product): void
    {
        foreach ($this->validators as $validator) {
            $validator->validate($product);	    
	}
    }
}

