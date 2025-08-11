<?php

namespace App\Controller;

use App\DTO\ServiceRequestInput;
use App\DTO\ServiceRequestStatusInput;
use App\DTO\ServiceRequestTransitionInput;
use App\Entity\Position;
use App\Entity\User;
use App\Handler\CustomerHandler;
use App\Handler\RequestHandler;
use App\Handler\ProductHandler;
use App\Workflow\RequestWorkflow;
use Brick\Math\RoundingMode;
use Brick\Money\Money;
use Knp\Bundle\SnappyBundle\Snappy\Response\PdfResponse;
use Knp\Snappy\Pdf;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

class RequestController extends AbstractController
{
    public function __construct(
        private readonly RequestHandler $handler,
        private readonly CustomerHandler $customerHandler,
        private readonly ProductHandler $productHandler,
        private readonly RequestWorkflow $workflow
    ) {
    }

    #[Route('/requests', name: 'request_index', methods: ['GET'])]
    public function index(#[CurrentUser] User $user): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        
        if ($this->isGranted('ROLE_PARTNER')) {
            $requests = $this->handler->listRequests($user);
        } else {
            $requests = $this->handler->listRequests();
        }

        // Transform requests for template
        $transformedRequests = array_map(function ($request) {
            return [
                'id' => $request->getId(),
                'tnr' => $request->getTnr(),
                'title' => $request->getTitle(),
                'status' => $request->getStatus(),
                'statusClass' => $this->getStatusClass($request->getStatus()),
                'statusLabel' => $this->getStatusLabel($request->getStatus()),
                'customer' => [
                    'name' => $request->getCustomer()?->getName() ?? 'N/A'
                ],
                'requestor' => [
                    'displayName' => $request->getRequestor()?->getDisplayName() ?? 'N/A',
                    'company' => [
                        'name' => $request->getRequestor()?->getCompany()?->getName() ?? 'N/A'
                    ]
                ],
                'createdAt' => $request->getCreatedAt()?->format('c'),
                'validatedAt' => $request->getValidatedAt()?->format('c')
            ];
        }, $requests);

        return $this->render('request/index.html.twig', [
            'requests' => $transformedRequests
        ]);
    }

    #[Route('/requests/{id}', name: 'request_show', methods: ['GET'])]
    public function show(int $id, #[CurrentUser] User $user): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        
        $request = $this->handler->getRequest($id);
        
        if ($this->isGranted('ROLE_PARTNER') && $request->getRequestor()->getCompany()->getId() !== $user->getCompany()->getId()) {
            throw $this->createAccessDeniedException('Access denied');
        }

        $transitions = $this->workflow->getEnabledTransitions($request);
        $products = $this->productHandler->listProducts();
        
        $canAddPosition = ($request->getStatus() === 0 && $this->isGranted('ROLE_PARTNER')) || 
                         ($request->getStatus() === 1 && !$this->isGranted('ROLE_PARTNER'));
        $canEditPositions = $canAddPosition;

        return $this->render('request/show.html.twig', [
            'request' => $request,
            'transitions' => $transitions,
            'products' => $products,
            'canAddPosition' => $canAddPosition,
            'canEditPositions' => $canEditPositions
        ]);
    }

    #[Route('/requests/new', name: 'request_new', methods: ['GET', 'POST'])]
    public function new(Request $request, #[CurrentUser] User $user): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        
        if ($request->isMethod('POST')) {
            $data = json_decode($request->getContent(), true);
            $input = new ServiceRequestInput($data);
            
            $serviceRequest = $this->handler->createRequest($input, $user);
            
            return $this->redirectToRoute('request_show', ['id' => $serviceRequest->getId()]);
        }

        $customers = $this->customerHandler->listCustomers();
        
        return $this->render('request/new.html.twig', [
            'customers' => $customers
        ]);
    }

    #[Route('/requests/{id}/transition', name: 'request_transition', methods: ['POST'])]
    public function transition(int $id, Request $request, #[CurrentUser] User $user): JsonResponse
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        
        $data = json_decode($request->getContent(), true);
        $transitionName = $data['name'] ?? null;
        
        if (!$transitionName) {
            return new JsonResponse(['error' => 'Transition name required'], 400);
        }
        
        try {
            $serviceRequest = $this->handler->getRequest($id);
            
            if ($this->isGranted('ROLE_PARTNER') && $serviceRequest->getRequestor()->getCompany()->getId() !== $user->getCompany()->getId()) {
                throw $this->createAccessDeniedException('Access denied');
            }
            
            $input = new ServiceRequestTransitionInput(['name' => $transitionName]);
            $this->handler->transitionRequest($id, $input, $user);
            
            return new JsonResponse(null, 204);
        } catch (\Exception $e) {
            return new JsonResponse(['error' => $e->getMessage()], 400);
        }
    }
    
    private function getStatusClass(int $status): string
    {
        return match ($status) {
            0 => 'status-draft',
            1 => 'status-awaiting', 
            2 => 'status-quoted',
            3 => 'status-ready',
            4 => 'status-started', 
            5 => 'status-finished',
            6 => 'status-archived',
            7 => 'status-cancelled',
            default => 'status-draft'
        };
    }
    
    private function getStatusLabel(int $status): string
    {
        return match ($status) {
            0 => 'Brouillon',
            1 => 'En attente',
            2 => 'Devis effecté', 
            3 => 'Prêt',
            4 => 'Commencé',
            5 => 'Terminé',
            6 => 'Archivé', 
            7 => 'Annulé',
            default => 'Inconnu'
        };
    }

    #[Route('/api/requests', name: 'api_request_list', methods: ['GET'])]
    public function listRequests(#[CurrentUser] User $user): Response
    {
        if ($this->isGranted('ROLE_PARTNER')) {
            $requests = $this->handler->listRequests($user);
        } else {
            $requests = $this->handler->listRequests();
        }
        return $this->json($requests, Response::HTTP_OK, [], $this->getDefaultContext());
    }

    #[Route('/api/requests/{id}', name: 'api_request_get', methods: ['GET'])]
    public function getRequestDetail(#[CurrentUser] User $user, int $id): Response
    {
        $request = $this->handler->getRequest($id);

        if ($this->isGranted('ROLE_PARTNER') && $request->getRequestor()->getCompany()->getId() !== $user->getCompany()->getId()) {
            throw new UnauthorizedHttpException('Access to this resource is protected');
        }

        return $this->json($request, Response::HTTP_OK, [], $this->getDefaultContext());
    }

    #[Route('/api/requests', name: 'api_request_create', methods: ['POST'])]
    public function createRequest(#[CurrentUser] User $user, ServiceRequestInput $input): Response
    {
        $customer = $this->customerHandler->getCustomer($user->getCompany(), $input->getCustomer());
        $request = $this->handler->createRequest($customer, $input);
        return $this->json($request, Response::HTTP_OK, [], $this->getDefaultContext());
    }

    #[Route('/api/requests/{id}', name: 'api_request_update', methods: ['PUT'])]
    public function updateRequestDataAction(int $id, ServiceRequestInput $input): Response
    {
        $request = $this->handler->updateRequest($id, $input);
        return $this->json($request, Response::HTTP_OK, [], $this->getDefaultContext());
    }

    #[Route('/api/requests/{id}/transitions', name: 'api_request_transitions', methods: ['GET'])]
    public function listRequestTransitions(int $id): Response
    {
        $transitions = $this->handler->getTransitions($id);
        return $this->json($transitions, Response::HTTP_OK);
    }

    #[Route('/api/requests/{id}/transition', name: 'api_request_transition', methods: ['POST'])]
    public function transitionRequestState(int $id, ServiceRequestTransitionInput $input): Response
    {
        $this->handler->transition($id, $input->getName());
        return new Response(null, Response::HTTP_NO_CONTENT);
    }

    #[Route('/api/requests/{id}/status', name: 'api_request_status_update', methods: ['PUT'])]
    public function updateRequestStatus(int $id, ServiceRequestStatusInput $input): Response
    {
        $this->handler->updateStatus($id, $input->getStatus());
        return new Response(null, Response::HTTP_NO_CONTENT);
    }

    #[Route('/api/requests/{id}/download', name: 'api_request_download', methods: ['GET'])]
    public function downloadPdfAction(int $id, Pdf $pdf)
    {
        $object = $this->handler->getRequest($id);
        $positions = $object->getPositions();
        $totalPrice = $positions->reduce(function (Money $acc, Position $p) {
            return Money::of($p->getTotalPrice(), 'CHF')->plus($acc);
        }, Money::of('0.0', 'CHF'));
        $totalCost = $positions->reduce(function (Money $acc, Position $p) {
            return Money::of($p->getTotalCost(), 'CHF')->plus($acc);
        }, Money::of('0.0', 'CHF'));
        $totalHT = $totalPrice->minus($totalCost);
        $totalTax = $totalHT->multipliedBy('0.081', RoundingMode::HALF_EVEN);
        $totalTTC = $totalHT->multipliedBy('1.081', RoundingMode::HALF_EVEN);

        $html = $this->renderView('requests/pdf.html.twig', [
            'request' => $object,
            'totalPrice' => $totalPrice->getAmount(),
            'totalCost' => $totalCost->getAmount(),
            'totalHT' => $totalHT->getAmount(),
            'totalTax' => $totalTax->getAmount(),
            'totalTTC' => $totalTTC->getAmount()
        ]);
        return new PdfResponse($pdf->getOutputFromHtml($html, ['encoding' => 'UTF-8']), 'request-' . strtolower($object->getTnr()) . '.pdf');
    }


    private function getDefaultContext(): array
    {
        return [
            'groups' => ['request:read']
        ];
    }
}
