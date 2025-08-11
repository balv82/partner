<?php

namespace App\Entity;

use App\Repository\CompanyRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: CompanyRepository::class)]
#[ORM\Table(name: 'pt_companies')]
class Company
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['user:read', 'company:read', 'request:read', 'product:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 128)]
    #[Groups(['user:read', 'company:read', 'request:read', 'product:read'])]
    private ?string $name = null;

    #[ORM\OneToMany(mappedBy: 'company', targetEntity: User::class)]
    private Collection $users;

    #[ORM\OneToMany(mappedBy: 'company', targetEntity: PriceOverride::class)]
    private Collection $priceOverrides;

    #[ORM\OneToMany(mappedBy: 'owner', targetEntity: Customer::class)]
    private Collection $customers;

    public function __construct()
    {
        $this->users = new ArrayCollection();
        $this->priceOverrides = new ArrayCollection();
        $this->customers = new ArrayCollection();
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

    /**
     * @return Collection<int, User>
     */
    public function getUsers(): Collection
    {
        return $this->users;
    }

    public function addUser(User $user): static
    {
        if (!$this->users->contains($user)) {
            $this->users->add($user);
            $user->setCompany($this);
        }

        return $this;
    }

    public function removeUser(User $user): static
    {
        if ($this->users->removeElement($user)) {
            // set the owning side to null (unless already changed)
            if ($user->getCompany() === $this) {
                $user->setCompany(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, PriceOverride>
     */
    public function getPriceOverrides(): Collection
    {
        return $this->priceOverrides;
    }

    public function addPriceOverride(PriceOverride $priceOverride): static
    {
        if (!$this->priceOverrides->contains($priceOverride)) {
            $this->priceOverrides->add($priceOverride);
            $priceOverride->setCompany($this);
        }

        return $this;
    }

    public function removePriceOverride(PriceOverride $priceOverride): static
    {
        if ($this->priceOverrides->removeElement($priceOverride)) {
            // set the owning side to null (unless already changed)
            if ($priceOverride->getCompany() === $this) {
                $priceOverride->setCompany(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Customer>
     */
    public function getCustomers(): Collection
    {
        return $this->customers;
    }

    public function addCustomer(Customer $customer): static
    {
        if (!$this->customers->contains($customer)) {
            $this->customers->add($customer);
            $customer->setOwner($this);
        }

        return $this;
    }

    public function removeCustomer(Customer $customer): static
    {
        if ($this->customers->removeElement($customer)) {
            // set the owning side to null (unless already changed)
            if ($customer->getOwner() === $this) {
                $customer->setOwner(null);
            }
        }

        return $this;
    }
}
