<?php

declare(strict_types=1);

namespace App\Infrastructure\Repository;

use App\Application\Repository\ProductPriceHistoryRepositoryInterface;
use App\Infrastructure\Entity\Product;
use App\Infrastructure\Entity\ProductPriceHistory as Entity;
use App\Domain\ProductPriceHistory;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ProductPriceHistoryRepository extends ServiceEntityRepository implements ProductPriceHistoryRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Entity::class);
    }

    public function save(ProductPriceHistory $history): void
    {
        $entityManager = $this->getEntityManager();

        $entity = $this->transformToEntity($history);
        $entity->setProduct($entityManager->getReference(Product::class, $history->product->id));

        $entityManager->persist($entity);

        $entityManager->flush();
    }

    private function transformToEntity(ProductPriceHistory $history): Entity
    {
        $entity = new Entity();

        $entity->setOldPrice($history->oldPrice);
        $entity->setNewPrice($history->newPrice);
        $entity->setTime($history->time);

	return $entity;
    }
}

