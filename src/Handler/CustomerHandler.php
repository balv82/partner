<?php

namespace App\Handler;

use App\Entity\Company;
use App\Entity\Customer;
use App\Repository\CustomerRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

readonly class CustomerHandler
{
    public function __construct(private CustomerRepository        $repository,
                                private EntityManagerInterface $entityManager)
    {
    }

    public function listCustomers(?Company $owner): array
    {
        return $this->repository->findBy([
            'owner' => $owner
        ], ['name' => 'ASC']);
    }

    public function createCustomer(Company $company, \App\DTO\CustomerInput $input): Customer
    {
        $customer = new Customer();
        $customer->setName($input->getName());
        $customer->setOwner($company);

        $this->entityManager->persist($customer);
        $this->entityManager->flush();

        return $customer;
    }

    public function getCustomer(?Company $company, int $id): Customer
    {
        if (null === ($customer = $this->repository->findOneBy(['owner' => $company, 'id' => $id]))) {
            throw new NotFoundHttpException('Customer was not found !');
        }
        return $customer;
    }
}