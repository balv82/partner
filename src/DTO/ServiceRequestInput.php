<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;


class ServiceRequestInput implements InputInterface
{
    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\Length(max: 128, groups: ['create', 'update'])]
    private ?string $title = null;

    #[Assert\Length(max: 4096, groups: ['create', 'update'])]
    private ?string $remarks = null;

    #[Assert\NotBlank(groups: ['create'])]
    private ?int $customer = null;

    private ?bool $prorata = false;

    /**
     * @return string|null
     */
    public function getTitle(): ?string
    {
        return $this->title;
    }

    /**
     * @param string|null $title
     */
    public function setTitle(?string $title): void
    {
        $this->title = $title;
    }

    /**
     * @return string|null
     */
    public function getRemarks(): ?string
    {
        return $this->remarks;
    }

    /**
     * @param string|null $remarks
     */
    public function setRemarks(?string $remarks): void
    {
        $this->remarks = $remarks;
    }

    /**
     * @return int|null
     */
    public function getCustomer(): ?int
    {
        return $this->customer;
    }

    /**
     * @param int|null $customer
     */
    public function setCustomer(?int $customer): void
    {
        $this->customer = $customer;
    }

    /**
     * @return bool|null
     */
    public function isProrata(): ?bool
    {
        return $this->prorata;
    }

    /**
     * @param bool|null $prorata
     */
    public function setProrata(?bool $prorata): void
    {
        $this->prorata = $prorata;
    }
}