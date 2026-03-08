<?php

declare(strict_types=1);

namespace App\Application\Repository;

use App\Domain\ProductPriceHistory;

interface ProductPriceHistoryRepositoryInterface
{
    public function save(ProductPriceHistory $history): void;
}
