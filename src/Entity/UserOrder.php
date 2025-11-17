<?php

namespace App\Entity;

use App\Enum\OrderStatus;
use App\Repository\UserOrderRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: UserOrderRepository::class)]
class UserOrder
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['get_order'])]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'userOrders')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['get_order'])]
    private ?User $user = null;

    #[ORM\OneToOne(inversedBy: 'userOrder', cascade: ['persist', 'remove'])]
    #[Groups(['get_order'])]
    private ?Visit $userVisit = null;

    #[ORM\Column(enumType: OrderStatus::class)]
    #[Groups(['get_order'])]
    private ?OrderStatus $status = null;

    #[ORM\Column]
    #[Groups(['get_order'])]
    private ?\DateTime $creationDate = null;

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

    public function getUserVisit(): ?Visit
    {
        return $this->userVisit;
    }

    public function setUserVisit(?Visit $userVisit): static
    {
        $this->userVisit = $userVisit;

        return $this;
    }

    public function getStatus(): ?OrderStatus
    {
        return $this->status;
    }

    public function setStatus(OrderStatus $status): static
    {
        $this->status = $status;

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
}
