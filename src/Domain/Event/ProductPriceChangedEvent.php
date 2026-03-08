<?php

declare(strict_types=1);

namespace App\Domain\Event;

use Symfony\Contracts\EventDispatcher\Event;

class ProductPriceChangedEvent extends Event
{
    public function __construct(
        public int $id,
        public int $oldPrice,
        public int $newPrice,
    ) {
    }
}

