<?php

namespace App\DTO;

use App\Entity\PriceOverride;
use App\Entity\User;
use App\Repository\CompanyRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

class CompanyInput implements InputInterface
{
    #[Assert\NotBlank(groups: ['create'])]
    #[Groups(['company:read'])]
    private ?string $name = null;

    public function __construct()
    {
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
}
