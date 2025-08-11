<?php

namespace App\Entity;

use App\Repository\PositionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: PositionRepository::class)]
#[ORM\Table(name: 'pt_positions')]
class Position
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['position:read'])]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'positions')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['position:write'])]
    private ?ServiceRequest $request = null;

    #[ORM\ManyToOne(inversedBy: 'positions')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Product $product = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    #[Groups(['position:read', 'position:write'])]
    private ?string $amount = null;

    #[ORM\Column]
    #[Groups(['position:read', 'position:write'])]
    private ?int $position = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    #[Groups(['position:read'])]
    private ?string $totalPrice = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    #[Groups(['position:read'])]
    private ?string $totalCost = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    #[Groups(['position:read'])]
    private ?string $totalGain = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    #[Groups(['position:read', 'position:write'])]
    private ?string $price = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    #[Groups(['position:read', 'position:write'])]
    private ?string $cost = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['position:read', 'position:write'])]
    private ?array $data = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    #[Groups(['position:read'])]
    public function getName(): string
    {
        $name = $this->product->getName();
        if ($this->product->getPricingType() !== 'fixed') {
            if (isset($this->data['workstations'])) {
                $name .= ' ' . $this->data['workstations'] . '/';
            } else {
                $name .= ' 0/';
            }
            $name .= $this->data['servers'] ?? 0;
        }

        return $name;
    }

    #[Groups(['position:read'])]
    public function getType(): int
    {
        return $this->product->getType();
    }


    #[Groups(['position:read'])]
    public function getUnit(): ?string
    {
        return $this->product->getUnit();
    }

    public function getRequest(): ?ServiceRequest
    {
        return $this->request;
    }

    public function setRequest(?ServiceRequest $request): static
    {
        $this->request = $request;

        return $this;
    }

    public function getProduct(): ?Product
    {
        return $this->product;
    }

    public function setProduct(?Product $product): static
    {
        $this->product = $product;

        return $this;
    }

    public function getAmount(): ?string
    {
        return $this->amount;
    }

    public function setAmount(?string $amount): static
    {
        $this->amount = $amount;

        return $this;
    }

    public function getPosition(): ?int
    {
        return $this->position;
    }

    public function setPosition(int $position): static
    {
        $this->position = $position;

        return $this;
    }

    public function getTotalPrice(): ?string
    {
        return $this->totalPrice;
    }

    public function setTotalPrice(string $totalPrice): static
    {
        $this->totalPrice = $totalPrice;

        return $this;
    }

    public function getTotalCost(): ?string
    {
        return $this->totalCost;
    }

    public function setTotalCost(?string $totalCost): static
    {
        $this->totalCost = $totalCost;

        return $this;
    }

    public function getTotalGain(): ?string
    {
        return $this->totalGain;
    }

    public function setTotalGain(string $totalGain): static
    {
        $this->totalGain = $totalGain;

        return $this;
    }

    public function getPrice(): ?string
    {
        return $this->price;
    }

    public function setPrice(?string $price): static
    {
        $this->price = $price;

        return $this;
    }

    public function getCost(): ?string
    {
        return $this->cost;
    }

    public function setCost(?string $cost): static
    {
        $this->cost = $cost;

        return $this;
    }

    public function getData(): ?array
    {
        return $this->data;
    }

    public function setData(?array $data): static
    {
        $this->data = $data;

        return $this;
    }
}
