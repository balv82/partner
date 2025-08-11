<?php

namespace App\Controller;

use App\DTO\CompanyInput;
use App\Handler\CompanyHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
class CompanyController extends AbstractController
{
    public function __construct(private readonly CompanyHandler $handler)
    {
    }

    #[Route('/api/companies', name: 'api_list_companies', methods: ['GET'])]
    public function listCompanies(): Response
    {
        $companies = $this->handler->listCompanies();
        return $this->json($companies, Response::HTTP_OK, [], $this->getDefaultContext());
    }

    #[Route('/api/companies/{id}', name: 'api_get_company', methods: ['GET'])]
    public function getCompany(int $id): Response
    {
        $company = $this->handler->getCompany($id);
        return $this->json($company, Response::HTTP_OK, [], $this->getDefaultContext());
    }

    #[Route('/api/companies', name: 'api_create_company', methods: ['POST'])]
    public function createCompany(CompanyInput $input): Response
    {
        $company = $this->handler->createCompany($input);
        return $this->json($company, Response::HTTP_OK, [], $this->getDefaultContext());
    }

    #[Route('/api/companies/{id}', name: 'api_update_company', methods: ['PUT'])]
    public function updateCompany(int $id, CompanyInput $input): Response
    {
        $company = $this->handler->updateCompany($id, $input);
        return $this->json($company, Response::HTTP_OK, [], $this->getDefaultContext());
    }

    #[Route('/api/companies/{id}', name: 'api_delete_company', methods: ['DELETE'])]
    public function deleteCompany(int $id): Response
    {
        $this->handler->deleteCompany($id);
        return new Response(null, Response::HTTP_NO_CONTENT);
    }

    private function getDefaultContext(): array
    {
        return ['groups' => ['company:read']];
    }
}
