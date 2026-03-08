<?php

declare(strict_types=1);

namespace App\Domain;

class Product
{
    public const string ACTIVE = 'active';

    public ?int $id = null;

    public string $name;

    public string $sku;

    public ?int $price;

    public ?string $currency;

    public string $status;
}

