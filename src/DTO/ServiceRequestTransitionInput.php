<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;


class ServiceRequestTransitionInput implements InputInterface
{
    #[Assert\NotBlank(groups: ['create'])]
    private ?string $name = null;

    /**
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }

    /**
     * @param string|null $name
     */
    public function setName(?string $name): void
    {
        $this->name = $name;
    }
}