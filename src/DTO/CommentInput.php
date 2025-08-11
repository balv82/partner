<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;


class CommentInput implements InputInterface
{
    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\Length(max: 4096, groups: ['create', 'update'])]
    private ?string $content = null;

    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\Positive()]
    private ?int $request = null;

    /**
     * @return string|null
     */
    public function getContent(): ?string
    {
        return $this->content;
    }

    /**
     * @param string|null $content
     */
    public function setContent(?string $content): void
    {
        $this->content = $content;
    }

    /**
     * @return int|null
     */
    public function getRequest(): ?int
    {
        return $this->request;
    }

    /**
     * @param int|null $request
     */
    public function setRequest(?int $request): void
    {
        $this->request = $request;
    }
}