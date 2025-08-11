<?php

namespace App\Handler;

use App\DTO\CompanyInput;
use App\DTO\PriceOverrideInput;
use App\DTO\ProductInput;
use App\Entity\Company;
use App\Entity\PriceOverride;
use App\Entity\Product;
use App\Event\CompanyEvent;
use App\Event\ProductEvent;
use App\Repository\CompanyRepository;
use App\Repository\ProductRepository;
use Brick\Money\Money;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

readonly class CompanyHandler
{
    public function __construct(private CompanyRepository        $repository,
                                private EntityManagerInterface   $entityManager,
                                private EventDispatcherInterface $eventDispatcher)
    {
    }

    public function getCompany(int $id): Company
    {
        if (null === ($company = $this->repository->findOneBy(['id' => $id]))) {
            throw new NotFoundHttpException('Cannot find company of id [' . $id . '] !');
        }
        return $company;
    }

    public function listCompanies()
    {
        return $this->repository->findAll();
    }

    public function createCompany(CompanyInput $input): Company
    {
        $company = new Company();
        $company->setName($input->getName());
        $this->entityManager->persist($company);
        $this->entityManager->flush();
        $this->eventDispatcher->dispatch(new CompanyEvent($company), 'company.created');
        return $company;
    }

    public function updateCompany(int $id, CompanyInput $input): Company
    {
        $company = $this->getCompany($id);

        if ($input->getName() !== null && $company->getName() !== $input->getName()) {
            $company->setName($input->getName());
            $this->entityManager->persist($company);
            $this->entityManager->flush();
            $this->eventDispatcher->dispatch(new CompanyEvent($company), 'company.updated');
        }

        return $company;

    }

    public function deleteCompany(int $id): Company
    {
        $company = $this->getCompany($id);

        $this->entityManager->remove($company);
        $this->entityManager->flush();

        $this->eventDispatcher->dispatch(new CompanyEvent($company), 'company.deleted');

        return $company;

    }
}