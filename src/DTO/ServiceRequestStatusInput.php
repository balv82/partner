<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;


class ServiceRequestStatusInput implements InputInterface
{
    #[Assert\NotBlank(groups: ['update'])]
    #[Assert\Choice(choices: [1, 2, 3, 4, 5, 6, 7])]
    private ?int $status = null;


    /**
     * @return int|null
     */
    public function getStatus(): ?int
    {
        return $this->status;
    }

    /**
     * @param int|null $status
     */
    public function setStatus(?int $status): void
    {
        $this->status = $status;
    }
}