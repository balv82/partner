<?php

namespace App\Entity;

use App\Repository\RequestRepository;
use App\Util\CodeGenerator;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Context;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;

#[ORM\Entity(repositoryClass: RequestRepository::class)]
#[ORM\Table(name: 'pt_requests')]
class ServiceRequest
{
    const STATUS_DRAFT = 0;
    const STATUS_AWAITING_QUOTE = 1;
    const STATUS_QUOTED = 2;
    const STATUS_READY = 3;
    const STATUS_STARTED = 4;
    const STATUS_FINISHED = 5;
    const STATUS_ARCHIVED = 6;
    const STATUS_CANCELLED = 7;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['request:read', 'read', 'position:write'])]
    private ?int $id = null;

    #[ORM\Column(length: 8)]
    #[Groups(['request:read', 'read'])]
    private ?string $tnr = null;

    #[Groups(['request:read', 'read'])]
    #[ORM\ManyToOne()]
    private ?Customer $customer = null;

    #[ORM\ManyToOne(inversedBy: 'requests')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['request:read', 'read'])]
    private ?User $requestor = null;

    #[ORM\Column]
    #[Groups(['request:read', 'read'])]
    private ?int $status = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['request:read', 'read'])]
    private ?string $title = null;

    #[ORM\Column]
    #[Groups(['request:read', 'read'])]
    #[Context(
        normalizationContext: [DateTimeNormalizer::FORMAT_KEY => 'd/m/Y H:i']
    )]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\ManyToOne]
    #[Groups(['request:read', 'read'])]
    private ?User $validator = null;

    #[ORM\OneToMany(mappedBy: 'request', targetEntity: Position::class, cascade: ['persist'],orphanRemoval: true)]
    private Collection $positions;

    #[ORM\OneToMany(mappedBy: 'request', targetEntity: Comment::class, cascade: ['persist'], orphanRemoval: true)]
    private Collection $comments;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['request:read', 'read'])]
    private ?string $remark = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $validatedAt = null;

    #[ORM\Column(nullable: true)]
    private ?int $quoteId = null;

    #[ORM\Column(nullable: true)]
    private ?int $invoiceId = null;

    #[ORM\Column]
    #[Groups(['request:read', 'read'])]
    private ?bool $prorata = false;

    public function __construct()
    {
        $this->tnr = CodeGenerator::generate2(3);
        $this->createdAt = new \DateTimeImmutable();
        $this->status = 0;
        $this->positions = new ArrayCollection();
        $this->comments = new ArrayCollection();
    }

    #[Groups(['request:read', 'read'])]
    public function hasQuote(): bool
    {
        return $this->quoteId !== null && $this->quoteId > 0;
    }

    #[Groups(['request:read', 'read'])]
    public function hasInvoice(): bool
    {
        return $this->invoiceId !== null && $this->invoiceId > 0;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTnr(): ?string
    {
        return $this->tnr;
    }

    public function setTnr(string $tnr): static
    {
        $this->tnr = $tnr;

        return $this;
    }

    public function getCustomer(): ?Customer
    {
        return $this->customer;
    }

    public function setCustomer(Customer $customer): static
    {
        $this->customer = $customer;

        return $this;
    }

    public function getRequestor(): ?User
    {
        return $this->requestor;
    }

    public function setRequestor(?User $requestor): static
    {
        $this->requestor = $requestor;

        return $this;
    }

    public function getStatus(): ?int
    {
        return $this->status;
    }

    public function setStatus(int $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getValidator(): ?User
    {
        return $this->validator;
    }

    public function setValidator(?User $validator): static
    {
        $this->validator = $validator;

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
            $position->setRequest($this);
        }

        return $this;
    }

    public function removePosition(Position $position): static
    {
        if ($this->positions->removeElement($position)) {
            // set the owning side to null (unless already changed)
            if ($position->getRequest() === $this) {
                $position->setRequest(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Comment>
     */
    public function getComments(): Collection
    {
        return $this->comments;
    }

    public function addComment(Comment $comment): static
    {
        if (!$this->comments->contains($comment)) {
            $this->comments->add($comment);
            $comment->setRequest($this);
        }

        return $this;
    }

    public function removeComment(Comment $comment): static
    {
        if ($this->comments->removeElement($comment)) {
            // set the owning side to null (unless already changed)
            if ($comment->getRequest() === $this) {
                $comment->setRequest(null);
            }
        }

        return $this;
    }

    public function getRemark(): ?string
    {
        return $this->remark;
    }

    public function setRemark(?string $remark): static
    {
        $this->remark = $remark;

        return $this;
    }

    public function getValidatedAt(): ?\DateTimeImmutable
    {
        return $this->validatedAt;
    }

    public function setValidatedAt(?\DateTimeImmutable $validatedAt): static
    {
        $this->validatedAt = $validatedAt;

        return $this;
    }

    public function getQuoteId(): ?int
    {
        return $this->quoteId;
    }

    public function setQuoteId(?int $quoteId): static
    {
        $this->quoteId = $quoteId;

        return $this;
    }

    public function getInvoiceId(): ?int
    {
        return $this->invoiceId;
    }

    public function setInvoiceId(?int $invoiceId): static
    {
        $this->invoiceId = $invoiceId;

        return $this;
    }

    public function isProrata(): ?bool
    {
        return $this->prorata;
    }

    public function setProrata(?bool $prorata): static
    {
        $this->prorata = $prorata;

        return $this;
    }
}
