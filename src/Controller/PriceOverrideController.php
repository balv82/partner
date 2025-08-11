<?php

namespace App\Controller;

use App\DTO\PriceOverrideInput;
use App\DTO\ProductInput;
use App\Entity\PriceOverride;
use App\Handler\CompanyHandler;
use App\Handler\PriceOverrideHandler;
use App\Handler\ProductHandler;
use App\Service\BexioService;
use Brick\Money\Money;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Serializer\SerializerInterface;

class PriceOverrideController extends AbstractController
{
    public function  __construct(private readonly PriceOverrideHandler $handler,
                                 private readonly ProductHandler $productHandler,
                                 private readonly CompanyHandler $companyHandler)
    {
    }

    #[IsGranted('ROLE_ADMIN')]
    #[Route('/api/products/{id}/overrides', name: 'api_product_price_overrides', methods: ['GET'])]
    public function getProductPriceOverrides(int $id): Response
    {
        $product = $this->productHandler->getProduct($id);
        $overrides = $this->handler->getAllOverrides($product);
        return $this->json($overrides, Response::HTTP_OK, [], $this->getDefaultContext());
    }

    #[IsGranted('ROLE_ADMIN')]
    #[Route('/api/products/{id}/overrides', name: 'api_product_price_add_override', methods: ['POST'])]
    public function addPriceOverride(int $id, PriceOverrideInput $input): Response
    {
        $product = $this->productHandler->getProduct($id);
        $company = $this->companyHandler->getCompany($input->getCompany());
        $override = $this->handler->createOverride($product, $company, $input->getPrice());
        return $this->json($override, Response::HTTP_OK, [], $this->getDefaultContext());
    }

    #[IsGranted('ROLE_ADMIN')]
    #[Route('/api/products/{id}/overrides/{oid}', name: 'api_product_price_delete_override', methods: ['DELETE'])]
    public function deletePriceOverride(int $id, int $oid): Response
    {
        $product = $this->productHandler->getProduct($id);
        $override = $this->handler->deleteOverride($product, $oid);
        return new Response(null, Response::HTTP_NO_CONTENT);
    }

    protected function getDefaultContext(): array
    {
        return [
            'groups' => ['product:read']
        ];
    }
}
