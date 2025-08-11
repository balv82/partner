<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Scheb\TwoFactorBundle\Model\Totp\TotpConfiguration;
use Scheb\TwoFactorBundle\Model\Totp\TotpConfigurationInterface;
use Scheb\TwoFactorBundle\Model\Totp\TwoFactorInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: 'pt_users')]
class User implements UserInterface, PasswordAuthenticatedUserInterface, TwoFactorInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['user:read', 'comment:read', 'request:read', 'read'])]
    private ?int $id = null;

    #[ORM\Column(length: 180, unique: true)]
    #[Groups(['user:read', 'request:read', 'read'])]
    private ?string $email = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $totpSecret;

    #[ORM\Column(nullable: true)]
    #[Groups(['user:read', 'read'])]
    private ?bool $totpEnabled;

    #[ORM\Column]
    #[Groups(['user:read', 'read'])]
    private array $roles = [];

    /**
     * @var string The hashed password
     */
    #[ORM\Column]
    private ?string $password = null;

    #[ORM\OneToMany(mappedBy: 'requestor', targetEntity: ServiceRequest::class, orphanRemoval: true)]
    private Collection $requests;

    #[ORM\OneToMany(mappedBy: 'author', targetEntity: Comment::class, orphanRemoval: true)]
    private Collection $comments;

    #[ORM\Column(length: 255)]
    #[Groups(['user:read', 'comment:read', 'request:read', 'read'])]
    private ?string $displayName = '';

    #[ORM\Column]
    #[Groups(['user:read', 'read'])]
    private ?bool $changePassword = null;

    #[ORM\Column(nullable: true)]
    private ?int $bexioId = null;

    #[ORM\ManyToOne(inversedBy: 'users')]
    #[Groups(['user:read', 'request:read', 'read'])]
    private ?Company $company = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['user:read', 'request:read', 'read'])]
    private ?\DateTimeImmutable $lastAckTime = null;

    public function __construct()
    {
        $this->requests = new ArrayCollection();
        $this->comments = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    /**
     * @see UserInterface
     */
    public function eraseCredentials(): void
    {
        // If you store any temporary, sensitive data on the user, clear it here
        // $this->plainPassword = null;
    }

    /**
     * @return Collection<int, ServiceRequest>
     */
    public function getRequests(): Collection
    {
        return $this->requests;
    }

    public function addRequest(ServiceRequest $request): static
    {
        if (!$this->requests->contains($request)) {
            $this->requests->add($request);
            $request->setRequestor($this);
        }

        return $this;
    }

    public function removeRequest(ServiceRequest $request): static
    {
        if ($this->requests->removeElement($request)) {
            // set the owning side to null (unless already changed)
            if ($request->getRequestor() === $this) {
                $request->setRequestor(null);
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
            $comment->setAuthor($this);
        }

        return $this;
    }

    public function removeComment(Comment $comment): static
    {
        if ($this->comments->removeElement($comment)) {
            // set the owning side to null (unless already changed)
            if ($comment->getAuthor() === $this) {
                $comment->setAuthor(null);
            }
        }

        return $this;
    }

    public function getDisplayName(): ?string
    {
        return $this->displayName;
    }

    public function setDisplayName(string $displayName): static
    {
        $this->displayName = $displayName;

        return $this;
    }

    public function isChangePassword(): ?bool
    {
        return $this->changePassword;
    }

    public function setChangePassword(bool $changePassword): static
    {
        $this->changePassword = $changePassword;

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

    /**
     * @return mixed
     */
    public function getTotpSecret(): ?string
    {
        return $this->totpSecret;
    }

    /**
     * @param mixed $totpSecret
     */
    public function setTotpSecret(?string $totpSecret): void
    {
        $this->totpSecret = $totpSecret;
    }

    public function isTotpAuthenticationEnabled(): bool
    {
        return $this->totpEnabled === true;
    }

    public function getTotpAuthenticationUsername(): string
    {
        return $this->getUserIdentifier();
    }

    public function getTotpAuthenticationConfiguration(): ?TotpConfigurationInterface
    {
        return new TotpConfiguration($this->totpSecret, TotpConfiguration::ALGORITHM_SHA1, 30, 6);
    }

    /**
     * @return bool|null
     */
    public function getTotpEnabled(): ?bool
    {
        return $this->totpEnabled;
    }

    /**
     * @param bool|null $totpEnabled
     */
    public function setTotpEnabled(?bool $totpEnabled): void
    {
        $this->totpEnabled = $totpEnabled;
    }

    public function getCompany(): ?Company
    {
        return $this->company;
    }

    public function setCompany(?Company $company): static
    {
        $this->company = $company;

        return $this;
    }

    public function getLastAckTime(): ?\DateTimeImmutable
    {
        return $this->lastAckTime;
    }

    public function setLastAckTime(?\DateTimeImmutable $lastAckTime): static
    {
        $this->lastAckTime = $lastAckTime;

        return $this;
    }

}
