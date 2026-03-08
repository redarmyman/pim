<?php

declare(strict_types=1);

namespace App\Application\Validator;

use App\Domain\Product;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag]
interface SimpleUpdateProductValidatorInterface
{
    public function validate(Product $product): void;
}

