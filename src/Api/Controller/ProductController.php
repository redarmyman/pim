<?php

declare(strict_types=1);

namespace App\Api\Controller;

use App\Application\Command\AddProductCommand;
use App\Application\Command\DeleteProductCommand;
use App\Application\Command\UpdateProductCommand;
use App\Application\Queries\GetAllProductsQuery;
use App\Application\Queries\GetProductQuery;
use App\Domain\Product;
use App\Domain\ProductWithPriceHistory;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class ProductController
{
    public function __construct(
        private GetAllProductsQuery $getAllProducts,
        private AddProductCommand $addProduct,
	private UpdateProductCommand $updateProduct,
	private GetProductQuery $getProduct,
	private DeleteProductCommand $deleteProduct,
    ) {
    }

    #[Route('/api/product', methods: ['GET'])]
    #[OA\Response(
        response: 200,
        description: 'Returns list of products',
        content: new OA\JsonContent(
            type: 'array',
            items: new OA\Items(ref: new Model(type: Product::class, groups: ['full']))
        )
    )]
    #[OA\Parameter(
        name: 'status',
        in: 'query',
        description: 'Status parameter',
        schema: new OA\Schema(type: 'string')
    )]
    #[OA\Tag(name: 'products')]
    public function getAll(Request $request): JsonResponse
    {	
        return new JsonResponse(
            $this->getAllProducts->get($request->query->get('status', null))
        );
    }

    #[Route('/api/product', methods: ['POST'])]
    #[OA\Post(
        path: "/api/product",
        requestBody: new OA\RequestBody(required: true,
            content: new OA\MediaType(mediaType: "application/json",
            schema: new OA\Schema(required: ["name", "sku", "price", "currency", "status"],
                properties: [
                    new OA\Property(property: 'name', description: "Name", type: "string"),
                    new OA\Property(property: 'sku', description: "SKU", type: "string"),
                    new OA\Property(property: 'price', description: "Price", type: "int"),
                    new OA\Property(property: 'currency', description: "Currency", type: "string"),
                    new OA\Property(property: 'status', description: "Status", type: "string"),
                ]
        ))),
        tags: ["products"],
        responses: [
            new OA\Response(response: 201, description: "Successfull response"),
            new OA\Response(response: 400, description: "Bad Request"),
        ]
    )]
    public function addProduct(Request $request): JsonResponse
    {
        try {
            $this->addProduct->add($this->prepareProduct($request));
        } catch (\Exception $e) {
            return new JsonResponse(['message' => $e->getMessage()], 400);
        }

        return new JsonResponse([], 201);
    }

    #[Route('/api/product/{id}', methods: ['PUT'], requirements: ['id' => '\d+'])]
    #[OA\Put(
        path: "/api/product/{id}",
        parameters: [
           new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Product id',
                schema: new OA\Schema(type: 'int')
            )
        ],
        requestBody: new OA\RequestBody(required: true,
            content: new OA\MediaType(mediaType: "application/json",
            schema: new OA\Schema(required: ["name", "sku", "price", "currency", "status"],
                properties: [
                    new OA\Property(property: 'name', description: "Name", type: "string"),
                    new OA\Property(property: 'sku', description: "SKU", type: "string"),
                    new OA\Property(property: 'price', description: "Price", type: "int"),
                    new OA\Property(property: 'currency', description: "Currency", type: "string"),
                    new OA\Property(property: 'status', description: "Status", type: "string"),
                ]
        ))),
        tags: ["products"],
        responses: [
            new OA\Response(response: 201, description: "Successfull response"),
            new OA\Response(response: 400, description: "Bad Request"),
        ]
    )]
    public function updateProduct(Request $request, int $id): JsonResponse
    {
        try {
            $this->updateProduct->update($this->prepareProduct($request, $id));
        } catch (\Exception $e) {
            return new JsonResponse(['message' => $e->getMessage()], 400);
        }

        return new JsonResponse([], 201);
    }

    #[Route('/api/product/{id}', methods: ['GET'], requirements: ['id' => '\d+'])]
    #[OA\Response(
        response: 200,
        description: 'Returns product with price history',
        content: new OA\JsonContent(
            type: 'object',
            items: new OA\Items(ref: new Model(type: ProductWithPriceHistory::class, groups: ['full']))
        )
    )]
    #[OA\Parameter(
        name: 'id',
        in: 'path',
        description: 'Product Id',
        schema: new OA\Schema(type: 'int')
    )]
    #[OA\Tag(name: 'products')]
    public function get(int $id): JsonResponse
    {
        return new JsonResponse(
            $this->getProduct->get($id)
        );
    }

    #[Route('/api/product/{id}', methods: ['DELETE'], requirements: ['id' => '\d+'])]
    #[OA\Parameter(
        name: 'id',
        in: 'path',
        description: 'Product Id',
        schema: new OA\Schema(type: 'int')
    )]
    #[OA\Response(response: 201, description: "Successfull response")]
    #[OA\Tag(name: 'products')]
    public function delete(int $id): JsonResponse
    {
        try {
            $this->deleteProduct->delete($id);
        } catch(\Throwable $e) {
            return new JsonResponse(['message' => $e->getMessage()], 400);
        }

        return new JsonResponse([], 201);
    }

    private function prepareProduct(Request $request, ?int $id = null): Product
    {
        $payload = $request->getPayload();

        $product = new Product();
        $product->id = $id;
        $product->name = $payload->get('name');
        $product->sku = $payload->get('sku');
        $product->price = $payload->get('price');
        $product->currency = $payload->get('currency');
        $product->status = $payload->get('status');

        return $product;
    }
}

