<?php

namespace App\Handler;

use App\DTO\PositionInput;
use App\Entity\Position;
use App\Entity\Product;
use App\Entity\ServiceRequest;
use App\Entity\User;
use App\Event\PositionEvent;
use App\Repository\PositionRepository;
use Brick\Math\RoundingMode;
use Brick\Money\Money;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

readonly class PositionHandler
{
    public function __construct(private PositionRepository     $repository,
                                private EntityManagerInterface $entityManager,
                                private Security $security,
                                private EventDispatcherInterface $eventDispatcher,
                                private LoggerInterface $logger)
    {

    }
    public function getPosition($id): Position
    {
        if (null === ($position = $this->repository->findOneBy(['id' => $id]))) {
            throw new NotFoundHttpException('Cannot find position of id [' . $id . '] !');
        }
        return $position;
    }

    public function deletePosition(int $id): void
    {
        $position = $this->getPosition($id);
        $this->entityManager->remove($position);
        $this->entityManager->flush();

    }

    private function calculateDynamicPrice(Product $product, array $data): Money
    {
        $multiplier = 0;
        $priceWorkstation = 0;
        $priceServer = 0;

        switch($data['model']) {
            case 'noro':
                $multiplier = 2.4489;
                $priceWorkstation = 50.83;
                $priceServer = 75.76;
                break;
            case 'influenza':
                $multiplier = 2.2046;
                $priceWorkstation = 75.76;
                $priceServer = 94.62;
                break;
            case 'ebola':
                $multiplier = 1.9386;
                $priceWorkstation = 94.62;
                $priceServer = 172.25;
                break;
            case 'red_dust':
                $multiplier = 1.2019;
                $priceWorkstation = 172.25;
                $priceServer = 172.25;
                break;
        }

        $workstations = (int)$data['workstations'];
        $servers = (int)$data['servers'];

        $price = ($priceWorkstation * $workstations + $priceServer * $servers);
        $price = ($price + $price * $multiplier) / 0.82;
        $this->logger->info('$price = ' . $price);
        return Money::of($price, 'CHF', null, RoundingMode::HALF_UP);
    }

    private function calculateDynamicCost(Product $product, array $data): Money
    {
        return $this->calculateDynamicPrice($product, $data)->multipliedBy(0.82, RoundingMode::HALF_UP);
    }

    public function createPosition(ServiceRequest $request, Product $product, PositionInput $input): Position
    {
        $user = $this->security->getUser();
        $price = $this->calculatePrice($input->getPrice(), $user, $product);
        $cost = $this->calculateCost($input->getCost(), $user, $product);
        $data = array_merge($input->getData() ?? [], $product->getData() ?? []);

        $position = new Position();
        $position->setRequest($request);
        $position->setProduct($product);
        $position->setPosition($this->repository->getMaxPosition() + 1);

        if ($product->getPricingType() === 'fixed') {
            $position->setData($data);
            $position->setPrice($price->getAmount());
            $position->setCost($cost->getAmount());
            $position->setAmount($input->getAmount());
        } elseif ($product->getPricingType() === 'dynamic') {
            $position->setData($data);
            $position->setPrice($this->calculateDynamicPrice($product, $data)->getAmount());
            $position->setCost($this->calculateDynamicCost($product, $data)->getAmount());
            $position->setAmount(1);
        }

        $this->updateProductTotals($position);

        $this->entityManager->persist($position);
        $this->entityManager->flush();

        $this->eventDispatcher->dispatch(new PositionEvent($position), 'position.created');

        return $position;
    }

    public function updatePosition(int $id, PositionInput $input): Position
    {
        $position = $this->getPosition($id);

        $user = $this->security->getUser();

        $isAdmin = $this->security->isGranted('ROLE_ADMIN');

        if ($input->getPrice() !== null && $isAdmin) {
            $price = $this->calculatePrice($input->getPrice(), $user, $position->getProduct());
            $position->setPrice($price->getAmount());
        }
        if ($input->getCost() !== null && $isAdmin) {
            $cost = $this->calculateCost($input->getCost(), $user, $position->getProduct());
            $position->setCost($cost->getAmount());
        }

        if ($input->getAmount() !== null && $input->getAmount() !== $position->getAmount()) {
            $position->setAmount($input->getAmount());
        }

        $this->updateProductTotals($position);

        $this->entityManager->persist($position);
        $this->entityManager->flush();


        $this->eventDispatcher->dispatch(new PositionEvent($position), 'position.updated');

        return $position;
    }



    private function updateProductTotals(Position $position): void
    {
        $multiplier = ($position->getProduct()->getType() === 0 && $position->getProduct()->getPricingType() === 'fixed') ? 12 : 1;
        $price = Money::of($position->getPrice(), 'CHF');
        $cost = Money::of($position->getCost(), 'CHF');
        $totalPrice = $price->multipliedBy($position->getAmount())->multipliedBy($multiplier);
        $totalCost = $cost->multipliedBy($position->getAmount())->multipliedBy($multiplier);
        $position->setTotalPrice((string)$totalPrice->getAmount());
        $position->setTotalCost((string)$totalCost->getAmount());
        $position->setTotalGain((string)$totalPrice->minus($totalCost)->getAmount());
    }



    private function calculatePrice(?string $price, ?User $user, Product $product): Money
    {
        if ($price && $this->security->isGranted('ROLE_ADMIN')) {
            return Money::of($price, 'CHF');
        }

        return Money::of($product->getPrice(), 'CHF');
    }

    private function calculateCost(?string $cost, ?User $user, Product $product): Money
    {
        if ($cost && $this->security->isGranted('ROLE_ADMIN')) {
            return Money::of($cost, 'CHF');
        }
        if ($user !== null && $user->getCompany() != null) {
            foreach ($product->getOverrides() as $override) {
                if ($override->getCompany()->getId() === $user->getCompany()->getId()) {
                    return Money::of($override->getPrice(), 'CHF');
                }
            }
        }

        return Money::of($product->getCost(), 'CHF');
    }
}