<?php

namespace App\Entity;

use App\Repository\ProductRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
#[ORM\Table(name: 'pt_products')]
class Product
{
    const SUBSCRIPTION = 0;
    const ONE_SHOT = 1;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['product:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 128)]
    #[Groups(['product:read'])]
    private ?string $name = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    #[Groups(['product:read'])]
    private ?string $cost = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    #[Groups(['product:read'])]
    private ?string $price = null;

    #[ORM\Column]
    #[Groups(['product:read'])]
    private ?int $type = null;

    #[ORM\Column]
    #[Groups(['product:read'])]
    private ?bool $estimable = null;
    #[ORM\OneToMany(mappedBy: 'product', targetEntity: Position::class, orphanRemoval: true)]
    private Collection $positions;

    #[ORM\Column(length: 32, nullable: true)]
    #[Groups(['product:read'])]
    private ?string $unit = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['product:read'])]
    private ?int $bexioId = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['product:read'])]
    private ?string $description = null;

    #[ORM\OneToMany(mappedBy: 'product', targetEntity: PriceOverride::class, orphanRemoval: true)]
    private Collection $overrides;

    #[ORM\Column(length: 128, nullable: true)]
    #[Groups(['product:read'])]
    private ?string $category = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['product:read'])]
    private ?string $shortDescription = null;

    #[ORM\Column(length: 16)]
    #[Groups(['product:read'])]
    private ?string $pricingType = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['product:read', 'product:write'])]
    private ?array $data = null;


    public function __construct()
    {
        $this->positions = new ArrayCollection();
        $this->overrides = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getCost(): ?string
    {
        return $this->cost;
    }

    public function setCost(string $cost): static
    {
        $this->cost = $cost;

        return $this;
    }

    public function getPrice(): ?string
    {
        return $this->price;
    }

    public function setPrice(string $price): static
    {
        $this->price = $price;

        return $this;
    }

    /**
     * @return Collection<int, Position>
     */
    public function getPositions(): Collection
    {
        return $this->positions;
    }

    public function addPosition(Position $position): static
    {
        if (!$this->positions->contains($position)) {
            $this->positions->add($position);
            $position->setProduct($this);
        }

        return $this;
    }

    public function removePosition(Position $position): static
    {
        if ($this->positions->removeElement($position)) {
            // set the owning side to null (unless already changed)
            if ($position->getProduct() === $this) {
                $position->setProduct(null);
            }
        }

        return $this;
    }

    public function getType(): ?int
    {
        return $this->type;
    }

    public function setType(int $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function isEstimable(): ?bool
    {
        return $this->estimable;
    }

    public function setEstimable(bool $estimable): static
    {
        $this->estimable = $estimable;

        return $this;
    }

    public function getUnit(): ?string
    {
        return $this->unit;
    }

    public function setUnit(?string $unit): static
    {
        $this->unit = $unit;

        return $this;
    }

    public function getBexioId(): ?int
    {
        return $this->bexioId;
    }

    public function setBexioId(?int $bexioId): static
    {
        $this->bexioId = $bexioId;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    /**
     * @return Collection<int, PriceOverride>
     */
    public function getOverrides(): Collection
    {
        return $this->overrides;
    }

    public function addOverride(PriceOverride $ye): static
    {
        if (!$this->overrides->contains($ye)) {
            $this->overrides->add($ye);
            $ye->setProduct($this);
        }

        return $this;
    }

    public function removeOverride(PriceOverride $ye): static
    {
        if ($this->overrides->removeElement($ye)) {
            // set the owning side to null (unless already changed)
            if ($ye->getProduct() === $this) {
                $ye->setProduct(null);
            }
        }

        return $this;
    }

    public function getCategory(): ?string
    {
        return $this->category;
    }

    public function setCategory(?string $category): static
    {
        $this->category = $category;

        return $this;
    }

    public function getShortDescription(): ?string
    {
        return $this->shortDescription;
    }

    public function setShortDescription(?string $shortDescription): static
    {
        $this->shortDescription = $shortDescription;

        return $this;
    }

    public function getPricingType(): ?string
    {
        return $this->pricingType;
    }

    public function setPricingType(string $pricingType): static
    {
        $this->pricingType = $pricingType;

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
