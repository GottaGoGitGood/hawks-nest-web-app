<?php

namespace App\Entity;

use App\Enum\Reason;
use App\Repository\VisitRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: VisitRepository::class)]
class Visit implements \Stringable
{
    public $name;
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['get_user', 'get_visit', 'get_order'])]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'visits')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['get_visit'])]
    private ?User $user = null;

    #[ORM\Column]
    #[Groups(['get_visit', 'get_order'])]
    private ?\DateTime $visitDate = null;

    #[ORM\Column]
    #[Groups(['get_user', 'get_visit', 'get_order'])]
    private ?\DateTime $creationDate = null;

    #[ORM\Column(enumType: Reason::class)]
    #[Groups(['get_visit', 'get_order'])]
    private ?Reason $reason = null;

    #[ORM\OneToOne(mappedBy: 'userVisit', cascade: ['persist', 'remove'])]
    private ?UserOrder $userOrder = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['get_visit'])]
    private ?string $note = null;

    #[ORM\Column]
    #[Groups(['get_visit'])]
    private ?bool $open = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getVisitDate(): ?\DateTime
    {
        return $this->visitDate;
    }

    public function setVisitDate(\DateTime $visitDate): static
    {
        $this->visitDate = $visitDate;

        return $this;
    }

    public function getCreationDate(): ?\DateTime
    {
        return $this->creationDate;
    }

    public function setCreationDate(\DateTime $creationDate): static
    {
        $this->creationDate = $creationDate;

        return $this;
    }

    public function getReason(): ?Reason
    {
        return $this->reason;
    }

    public function setReason(Reason $reason): static
    {
        $this->reason = $reason;

        return $this;
    }

    public function getUserOrder(): ?UserOrder
    {
        return $this->userOrder;
    }

    public function setUserOrder(?UserOrder $userOrder): static
    {
        // unset the owning side of the relation if necessary
        if (!$userOrder instanceof UserOrder && $this->userOrder instanceof UserOrder) {
            $this->userOrder->setUserVisit(null);
        }

        // set the owning side of the relation if necessary
        if ($userOrder instanceof UserOrder && $userOrder->getUserVisit() !== $this) {
            $userOrder->setUserVisit($this);
        }

        $this->userOrder = $userOrder;

        return $this;
    }

    public function getNote(): ?string
    {
        return $this->note;
    }

    public function setNote(string $note): static
    {
        $this->note = $note;

        return $this;
    }

    public function getOpen(): ?bool
    {
        return $this->open;
    }

    public function setOpen(bool $open): static
    {
        $this->open = $open;

        return $this;
    }

    public function __toString(): string
    {
        // You can change this to whatever you want shown when it's used as a string
        return (string) ($this->name ?? $this->id);
    }
}
