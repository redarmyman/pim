<?php

declare(strict_types=1);

namespace App\Domain;

class SimpleProductPriceHistory
{
    public int $id;

    public int $oldPrice;

    public int $newPrice;

    public \DateTime $time;
}

