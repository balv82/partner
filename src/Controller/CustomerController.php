<?php

namespace App\Controller;

use App\DTO\CompanyInput;
use App\DTO\CustomerInput;
use App\Entity\User;
use App\Handler\CompanyHandler;
use App\Handler\CustomerHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class CustomerController extends AbstractController
{
    public function __construct(private readonly CustomerHandler $handler)
    {
    }

    #[Route('/api/customers', name: 'api_list_customers', methods: ['GET'])]
    public function listCustomers(#[CurrentUser] User $user): Response
    {
        $customers = $this->handler->listCustomers($user->getCompany());
        return $this->json($customers, Response::HTTP_OK, [], $this->getDefaultContext());
    }

    #[Route('/api/customers', name: 'api_create_customer', methods: ['POST'])]
    public function createCustomer(#[CurrentUser] User $user, CustomerInput $input): Response
    {
        $customer = $this->handler->createCustomer($user->getCompany(), $input);
        return $this->json($customer, Response::HTTP_OK, [], $this->getDefaultContext());
    }

    private function getDefaultContext(): array
    {
        return ['groups' => ['customer:read']];
    }
}
