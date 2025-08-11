<?php

namespace App\Controller;

use App\DTO\PositionInput;
use App\Entity\Position;
use App\Entity\Product;
use App\Entity\User;
use App\Handler\PositionHandler;
use App\Handler\ProductHandler;
use App\Handler\RequestHandler;
use App\Repository\PositionRepository;
use App\Repository\ProductRepository;
use App\Repository\RequestRepository;
use App\Service\BexioService;
use Brick\Money\Money;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Serializer\SerializerInterface;

class PositionController extends AbstractController
{
    public function  __construct(private readonly RequestHandler $requestHandler,
                                 private readonly PositionHandler $handler,
                                 private readonly ProductHandler $productHandler)
    {
    }

    #[Route('/api/positions', name: 'api_position_list', methods: ['GET'])]
    public function listPositions(#[MapQueryParameter(name: 'request')] int $rid): Response
    {
        $request = $this->requestHandler->getRequest($rid);
        return $this->json($request->getPositions()->toArray(), Response::HTTP_OK, [], $this->getDefaultContext());
    }

    #[Route('/api/positions', name: 'api_position_create', methods: ['POST'])]
    public function createPosition(PositionInput $input): Response
    {
        $request = $this->requestHandler->getRequest($input->getRequest());
        $product = $this->productHandler->getProduct($input->getProduct());
        $position = $this->handler->createPosition($request, $product, $input);
        return $this->json($position, Response::HTTP_OK, [], $this->getDefaultContext());
    }

    #[Route('/api/positions/{id}', name: 'api_position_get', methods: ['GET'])]
    public function getPosition(int $id): Response
    {
        $position = $this->handler->getPosition($id);
        return $this->json($position, Response::HTTP_OK, [], $this->getDefaultContext());
    }

    #[Route('/api/positions/{id}', name: 'api_position_delete', methods: ['DELETE'])]
    public function deletePosition(int $id): Response
    {
        $this->handler->deletePosition($id);
        return new Response(null, Response::HTTP_NO_CONTENT);
    }

    #[Route('/api/positions/{id}', name: 'api_position_update', methods: ['PUT'])]
    public function updatePosition(int $id, PositionInput $input): Response
    {
        $position = $this->handler->updatePosition($id, $input);
        return $this->json($position, Response::HTTP_OK, [], $this->getDefaultContext());
    }

    private function getDefaultContext(): array
    {
        return ['groups' => ['position:read']];
    }
}
