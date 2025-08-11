<?php

namespace App\Handler;

use App\DTO\PriceOverrideInput;
use App\DTO\ProductInput;
use App\Entity\Company;
use App\Entity\PriceOverride;
use App\Entity\Product;
use App\Event\ProductEvent;
use App\Repository\CompanyRepository;
use App\Repository\PriceOverrideRepository;
use App\Repository\ProductRepository;
use Brick\Money\Money;
use Doctrine\ORM\EntityManagerInterface;
use http\Exception\InvalidArgumentException;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

readonly class PriceOverrideHandler
{
    public function __construct(private PriceOverrideRepository  $repository,
                                private EntityManagerInterface   $entityManager,
                                private EventDispatcherInterface $eventDispatcher)
    {
    }


    public function getAllOverrides(Product $product): array
    {
        return $this->repository->findBy(['product' => $product]);
    }

    protected function getByProductAndCompany(Product $product, Company $company): ?PriceOverride
    {
        return $this->repository->findOneBy(['product' => $product, 'company' => $company]);

    }

    public function createOverride(Product $product, Company $company, string $price): PriceOverride
    {
        if (null === ($override = $this->getByProductAndCompany($product, $company))) {
            $override = new PriceOverride();
            $override->setProduct($product);
            $override->setCompany($company);
        }

        return $this->entityManager->wrapInTransaction(function (EntityManagerInterface $em) use ($override, $price) {
            $created = $override->getPrice() === null;
            $override->setPrice(Money::of($price, 'CHF')->getAmount());
            $em->persist($override);
            $this->eventDispatcher->dispatch(new ProductEvent($override->getProduct()), $created ? 'override.created' : 'override.updated');
            return $override;
        });
    }

    public function deleteOverride(Product $product, int $id): PriceOverride
    {
        if (null !== ($override = $this->repository->find($id))) {
            if ($override->getProduct()->getId() !== $product->getId()) {
                throw new InvalidArgumentException('Entity does not match !');
            }
            $this->entityManager->remove($override);
            $this->entityManager->flush();
            $this->eventDispatcher->dispatch(new ProductEvent($product), 'override.deleted');
        }
        return $override;
    }
}