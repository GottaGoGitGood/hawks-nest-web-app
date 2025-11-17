<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_USERNAME', fields: ['username'])]
#[UniqueEntity(fields: ['username'], message: 'There is already an account with this username')]
class User implements UserInterface, PasswordAuthenticatedUserInterface, \Stringable
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['get_user', 'get_visit', 'get_order'])]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    #[Groups(['get_user', 'get_visit', 'get_order'])]
    private ?string $username = null;

    #[ORM\Column(length: 255)]
    #[Groups(['get_user', 'get_visit', 'get_order'])]
    private ?string $firstName = null;

    #[ORM\Column(length: 255)]
    #[Groups(['get_user', 'get_visit', 'get_order'])]
    private ?string $lastName = null;

    #[ORM\Column(length: 255)]
    #[Groups(['get_user', 'get_visit', 'get_order'])]
    private ?string $hawkmail = null;

    /**
     * @var list<string> The user roles
     */
    #[ORM\Column]
    #[Groups(['get_user'])]
    private array $roles = [];

    /**
     * @var string The hashed password
     */
    #[ORM\Column]
    private ?string $password = null;
    private ?string $plainPassword = null;

    /**
     * @var Collection<int, Visit>
     */
    #[ORM\OneToMany(targetEntity: Visit::class, mappedBy: 'user', orphanRemoval: true)]
    #[Groups(['get_user'])]
    private Collection $visits;

    /**
     * @var Collection<int, UserOrder>
     */
    #[ORM\OneToMany(targetEntity: UserOrder::class, mappedBy: 'user')]
    private Collection $userOrders;

    public function __construct()
    {
        $this->visits = new ArrayCollection();
        $this->userOrders = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username): static
    {
        $this->username = $username;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->username;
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

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    public function getPlainPassword(): ?string
    {
        return $this->plainPassword;
    }

    public function setPlainPassword(string $password): static
    {
        $this->plainPassword = $password;

        return $this;
    }

    #[\Deprecated]
    public function eraseCredentials(): void
    {
        // @deprecated, to be removed when upgrading to Symfony 8
    }

    /**
     * @return Collection<int, Visit>
     */
    public function getVisits(): Collection
    {
        return $this->visits;
    }

    public function addVisit(Visit $visit): static
    {
        if (!$this->visits->contains($visit)) {
            $this->visits->add($visit);
            $visit->setUser($this);
        }

        return $this;
    }

    public function removeVisit(Visit $visit): static
    {
        // set the owning side to null (unless already changed)
        if ($this->visits->removeElement($visit) && $visit->getUser() === $this) {
            $visit->setUser(null);
        }

        return $this;
    }

    public function __toString(): string
    {
        return (string) $this->username;
    }

    /**
     * @return Collection<int, UserOrder>
     */
    public function getUserOrders(): Collection
    {
        return $this->userOrders;
    }

    public function addUserOrder(UserOrder $userOrder): static
    {
        if (!$this->userOrders->contains($userOrder)) {
            $this->userOrders->add($userOrder);
            $userOrder->setUser($this);
        }

        return $this;
    }

    public function removeUserOrder(UserOrder $userOrder): static
    {
        // set the owning side to null (unless already changed)
        if ($this->userOrders->removeElement($userOrder) && $userOrder->getUser() === $this) {
            $userOrder->setUser(null);
        }

        return $this;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(?string $firstName): static
    {
        $this->firstName = $firstName;

        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(?string $lastName): static
    {
        $this->lastName = $lastName;

        return $this;
    }

    public function getHawkmail(): ?string
    {
        return $this->hawkmail;
    }

    public function setHawkmail(?string $hawkmail): static
    {
        $this->hawkmail = $hawkmail;

        return $this;
    }
}
