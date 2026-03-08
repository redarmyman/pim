<?php

declare(strict_types=1);

namespace App\Domain;

class ProductWithPriceHistory extends Product
{
    public ?array $priceHistory;
}

