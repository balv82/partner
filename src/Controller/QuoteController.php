<?php

namespace App\Controller;

use App\DTO\ServiceRequestInput;
use App\Entity\Comment;
use App\Entity\Position;
use App\Entity\ServiceRequest;
use App\Entity\User;
use App\Handler\RequestHandler;
use App\Repository\CommentRepository;
use App\Repository\ProductRepository;
use App\Repository\UserRepository;
use App\Service\BexioService;
use Brick\Math\RoundingMode;
use Brick\Money\Money;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Knp\Bundle\SnappyBundle\Snappy\Response\PdfResponse;
use Knp\Snappy\Pdf;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Serializer\SerializerInterface;

class QuoteController extends AbstractController
{
    public function __construct(private readonly RequestHandler $handler,
                                private readonly BexioService $bexio)
    {
    }

    #[Route('/api/requests/{id}/quote', name: 'api_request_quote', methods: ['GET'])]
    public function downloadPdfQuote(int $id): Response
    {
        $request = $this->handler->getRequest($id);
        if ($request->getQuoteId()) {
            return $this->bexio->getQuotePdf($request->getQuoteId());
        }
        throw new NotFoundHttpException('Cannot find quote !');
    }

    #[Route('/api/requests/{id}/invoice', name: 'api_request_invoice', methods: ['GET'])]
    public function downloadPdfInvoice(int $id): Response
    {
        $request = $this->handler->getRequest($id);
        if ($request->getInvoiceId()) {
            return $this->bexio->getInvoicePdf($request->getInvoiceId());
        }
        throw new NotFoundHttpException('Cannot find invoice !');
    }


    #[Route('/api/requests/{id}/quote', name: 'api_request_quote_update', methods: ['PUT'])]
    public function updateQuoteAction(int $id): Response
    {
        $request = $this->handler->getRequest($id);
//        if (!$this->isGranted('QUOTE_UPDATE', $request)) {
//            throw new AccessDeniedHttpException('Insufficient rights to perform this action');
//        }
        try {
            $this->bexio->deleteQuote(abs($request->getQuoteId()));
        } catch (Exception $e) {

        }
        $this->bexio->createQuote($request, $request->isProrata());
        return new Response(null, Response::HTTP_NO_CONTENT);
    }
}
