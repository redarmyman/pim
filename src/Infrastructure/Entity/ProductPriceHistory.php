<?php

declare(strict_types=1);

namespace App\Infrastructure\Entity;

use App\Infrastructure\Entity\Product;
use App\Infrastructure\ProductPriceHistoryRepository;
use DateTime;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProductPriceHistoryRepository::class)]
class ProductPriceHistory
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private int $id;

    #[ORM\ManyToOne(targetEntity: Product::class, inversedBy: 'products')]
    private $product;

    #[ORM\Column]
    private int $oldPrice;

    #[ORM\Column]
    private int $newPrice;

    #[ORM\Column]
    private DateTime $time;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProduct(): Product
    {
        return $this->product;
    }

    public function setProduct(Product $product): void
    {
        $this->product = $product;
    }

    public function getOldPrice(): int
    {
        return $this->oldPrice;
    }

    public function setOldPrice(int $price): void
    {
        $this->oldPrice = $price;
    }

    public function getNewPrice(): int
    {
        return $this->newPrice;
    }

    public function setNewPrice(int $price): void
    {
        $this->newPrice = $price;
    }

    public function getTime(): DateTime
    {
        return $this->time;
    }

    public function setTime(DateTime $time): void
    {
        $this->time = $time;
    }
}

