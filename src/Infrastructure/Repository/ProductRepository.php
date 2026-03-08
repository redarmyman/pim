<?php

declare(strict_types=1);

namespace App\Infrastructure\Repository;

use App\Application\Repository\ProductRepositoryInterface;
use App\Domain\Product;
use App\Domain\ProductWithPriceHistory;
use App\Domain\SimpleProductPriceHistory;
use App\Infrastructure\Entity\Product as Entity;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ProductRepository extends ServiceEntityRepository implements ProductRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Entity::class);
    }

    public function getAllProducts(?string $status=null): array
    {
        $query = $this->createQueryBuilder('product')
            ->select('product');

        if ($status) {
            $query
                ->where('product.status = :status')
                ->setParameter('status', $status);
        }

        $products = $query
            ->getQuery()
            ->getResult();

        return $this->transformProducts($products);
    }

    public function getProductById(int $id): ?Product
    {
        $entities = $this->createQueryBuilder('product')
            ->leftJoin('product.priceHistory', 'history')
            ->where('product.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getResult()
        ;

        if (!$entities) {
            return null;
        }

        return $this->transformProducts($entities)[0];
    }

    public function getProductWithPriceHistoryById(int $id): ?ProductWithPriceHistory
    {
        $entities = $this->createQueryBuilder('product')
            ->leftJoin('product.priceHistory', 'history')
            ->where('product.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getResult()
        ;

        if (!$entities) {
            return null;
        }

        return $this->transformProductsWithPriceHistory($entities)[0];
    }

    public function getActiveProductBySku(string $sku): ?Product
    {
        $entities = $this->createQueryBuilder('product')
            ->where('product.sku = :sku')
            ->andWhere('product.status = :status')
            ->setParameter('sku', $sku)
            ->setParameter('status', Product::ACTIVE)
            ->getQuery()
            ->getResult()
        ;

        if (!$entities) {
            return null;
        }

        return $this->transformProducts($entities)[0];
    }

    public function addProduct(Product $product): void
    {
        $entityManager = $this->getEntityManager();

        $entityManager->persist($this->transformToEntity($product));
        $entityManager->flush();
    }

    public function updateProduct(Product $product): void
    {
        $entity = $this->findOneById($product->id);
	    
        $entityManager = $this->getEntityManager();

        $this->transformToEntity($product, $entity);
        $entityManager->flush();
    }

    public function deleteProduct(int $id): void
    {
        $entityManager = $this->getEntityManager();

        $entityManager->remove($this->findOneById($id));
        $entityManager->flush();
    }

    private function transformToEntity(Product $product, ?Entity $entity = null): Entity
    {
        $entity = $entity ?? new Entity();
        $entity->setName($product->name);
        $entity->setSku($product->sku);
        $entity->setPrice($product->price);
        $entity->setCurrency($product->currency);
        $entity->setStatus($product->status);

        return $entity;
    }

    private function transformProducts(array $entities): array
    {
        $products = [];

        foreach ($entities as $entity) {
            $product = new Product();
            $product->id = $entity->getId();
            $product->name = $entity->getName();
            $product->sku = $entity->getSku();
            $product->price = $entity->getPrice();
            $product->currency = $entity->getCurrency();
            $product->status = $entity->getStatus();

            $products[] = $product;    
        }

        return $products;
    }

    private function transformProductsWithPriceHistory(array $entities): array
    {
        $products = [];

        foreach ($entities as $entity) {
            $product = new ProductWithPriceHistory();
            $product->id = $entity->getId();
            $product->name = $entity->getName();
            $product->sku = $entity->getSku();
            $product->price = $entity->getPrice();
            $product->currency = $entity->getCurrency();
            $product->status = $entity->getStatus();

            $priceHistoryEntities = $entity->getPriceHistory();
            $product->priceHistory = [];

            foreach ($priceHistoryEntities as $priceEntity) {
                $productHistory = new SimpleProductPriceHistory();
                $productHistory->id = $priceEntity->getId();
                $productHistory->oldPrice = $priceEntity->getOldPrice();
                $productHistory->newPrice = $priceEntity->getNewPrice();
                $productHistory->time = $priceEntity->getTime();

                $product->priceHistory[] = $productHistory;
            }
		    
            $products[] = $product;
	}

        return $products;
    }
}

