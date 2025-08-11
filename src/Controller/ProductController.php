<?php

namespace App\Controller;

use App\DTO\PriceOverrideInput;
use App\DTO\ProductInput;
use App\Entity\PriceOverride;
use App\Entity\User;
use App\Handler\ProductHandler;
use App\Service\BexioService;
use Brick\Money\Money;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Serializer\SerializerInterface;

class ProductController extends AbstractController
{
    public function  __construct(private readonly ProductHandler $handler)
    {
    }

    #[Route('/api/products', name: 'api_product_list', methods: ['GET'])]
    public function listProductsAction(#[CurrentUser] User $user): Response
    {
        return $this->json($this->handler->getAllProducts($user->getCompany()), Response::HTTP_OK, [], $this->getDefaultContext());
    }


    #[Route('/api/products/bexio', name: 'api_products_bexio', methods: ['GET'])]
    public function listProductsFromBexio(BexioService $bexioService): Response
    {
        return new JsonResponse($bexioService->listArticles(), Response::HTTP_OK, [], true);
    }


    #[IsGranted('ROLE_ADMIN')]
    #[Route('/api/products', name: 'api_product_create', methods: ['POST'])]
    public function createProductAction(ProductInput $input): Response
    {
        $product = $this->handler->createProduct($input);
        return $this->json($product, Response::HTTP_OK, [], $this->getDefaultContext());
    }

    #[IsGranted('ROLE_ADMIN')]
    #[Route('/api/products/{id}', name: 'api_product_update', methods: ['PUT'])]
    public function updateProductAction(int $id, ProductInput $input): Response
    {
        $product = $this->handler->updateProduct($id, $input);
        return $this->json($product, Response::HTTP_OK, [], $this->getDefaultContext());
    }

    #[IsGranted('ROLE_ADMIN')]
    #[Route('/api/products/{id}', name: 'api_product_delete', methods: ['DELETE'])]
    public function deleteProduct(int $id): Response
    {
        $this->handler->deleteProduct($id);
        return new Response(null, Response::HTTP_NO_CONTENT);
    }

    protected function getDefaultContext(): array
    {
        return [
            'groups' => ['product:read']
        ];
    }
}
