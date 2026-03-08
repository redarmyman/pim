<?php

declare(strict_types=1);

namespace App\Application\EventListener;

use App\Application\Repository\ProductPriceHistoryRepositoryInterface;
use App\Domain\Event\ProductPriceChangedEvent;
use App\Domain\Product;
use App\Domain\ProductPriceHistory;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

#[AsEventListener]
final class ProductPriceChangedListener
{
    public function __construct(
        private ProductPriceHistoryRepositoryInterface $repository
    ) {
    }
	    
    public function __invoke(ProductPriceChangedEvent $event): void
    {
        $product = new Product();
        $product->id = $event->id;

	$history = new ProductPriceHistory();
	$history->product = $product;
	$history->oldPrice = $event->oldPrice;
	$history->newPrice = $event->newPrice;
	$history->time = new \DateTime();

	$this->repository->save($history);
    }
}

