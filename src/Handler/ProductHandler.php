<?php

namespace App\Handler;

use App\DTO\PriceOverrideInput;
use App\DTO\ProductInput;
use App\Entity\Company;
use App\Entity\PriceOverride;
use App\Entity\Product;
use App\Event\ProductEvent;
use App\Repository\CompanyRepository;
use App\Repository\ProductRepository;
use Brick\Money\Money;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

readonly class ProductHandler
{
    public function __construct(private ProductRepository        $repository,
                                private Security $security,
                                private EntityManagerInterface   $entityManager,
                                private EventDispatcherInterface $eventDispatcher)
    {
    }

    public function getProduct(int $id): Product
    {
        if (null === ($product = $this->repository->findOneBy(['id' => $id]))) {
            throw new NotFoundHttpException('Cannot find product of id [' . $id . '] !');
        }
        return $product;
    }

    public function createProduct(ProductInput $input): Product
    {
        $product = new Product();
        $product->setName($input->getName());
        $product->setShortDescription($input->getShortDescription());
        $product->setDescription($input->getDescription());
        $product->setPricingType($input->getPricingModel());
        $product->setData(['dummy' => true]);
        $product->setPrice(Money::of($input->getPrice() ?? '0.0', 'CHF')->getAmount());
        $product->setCost(Money::of($input->getCost() ?? '0.0', 'CHF')->getAmount());
        $product->setEstimable($input->isEstimable() ?? false);
        $product->setCategory($input->getCategory());
        $product->setUnit($input->getUnit());
        $product->setType($input->getType());

        // created a new product
        $this->entityManager->persist($product);
        $this->entityManager->flush();

        $this->eventDispatcher->dispatch(new ProductEvent($product), ProductEvent::EVENT_CREATED);

        return $product;
    }

    public function getAllProducts(?Company $company)
    {
        $products = $this->repository->findAll();
//        if (null === $company || $this->security->isGranted('ROLE_ADMIN')) {
//            return $products;
//        }

        return array_map(function(Product $product) use ($company) {
            $product->setCost($this->getCustomerCost($product, $company));
            return $product;
        }, $products);
    }

    public function updateProduct(int $id, ProductInput $input): Product
    {
        $product = $this->getProduct($id);

        if ($input->getName() && $input->getName() !== $product->getName()) {
            $product->setName(trim($input->getName()));
        }

        if ($input->getShortDescription() && $input->getShortDescription() !== $product->getShortDescription()) {
            $product->setShortDescription(trim($input->getShortDescription()));
        }

        if ($input->getDescription() && $input->getDescription() !== $product->getDescription()) {
            $product->setDescription(trim($input->getDescription()));
        }

        if ($input->getPrice()) {
            $product->setPrice(Money::of($input->getPrice(), 'CHF')->getAmount());
        }

        if ($input->getCost()) {
            $product->setCost(Money::of($input->getCost(), 'CHF')->getAmount());
        }

        if ($input->getCategory()) {
            $product->setCategory($input->getCategory());
        }

        if ($input->getType() && $input->getType() !== $product->getType()) {
            $product->setType($input->getType());
        }
        if ($input->isEstimable() !== null && $input->isEstimable() !== $product->isEstimable()) {
            $product->setEstimable($input->isEstimable());
        }

        if ($input->getUnit() && $input->getUnit() !== $product->getUnit()) {
            $product->setUnit(trim($input->getUnit()));
        }

        if ($input->getData() && $input->getData() !== $product->getData()) {
            $product->setData($input->getData());
        }

        $this->entityManager->flush();
        $this->eventDispatcher->dispatch(new ProductEvent($product), ProductEvent::EVENT_UPDATED);

        return $product;
    }

    public function deleteProduct(int $id): void
    {
        $product = $this->getProduct($id);

        $this->entityManager->remove($product);
        $this->entityManager->flush();

        $this->eventDispatcher->dispatch(new ProductEvent($product), ProductEvent::EVENT_DELETED);
    }

    private function getCustomerCost(Product $product, Company $company): ?string
    {
        if (null === ($override = $product->getOverrides()->findFirst(function (int $key, PriceOverride $override) use ($company) {
           return $override->getCompany()->getId() === $company->getId();
        }))) {
            return $product->getCost();
        }
        return $override->getPrice();
    }
}