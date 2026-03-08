<?php

declare(strict_types=1);

namespace App\Domain;

use DateTime;

class ProductPriceHistory extends SimpleProductPriceHistory
{
    public Product $product;
}

