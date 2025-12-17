<?php

namespace App\Entity;

use App\Enum\OrderStatus;
use App\Repository\UserOrderRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: UserOrderRepository::class)]
class UserOrder implements \Stringable
{
    public $name;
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

    /**
     * @var Collection<int, OrderLineItem>
     */
    #[ORM\OneToMany(targetEntity: OrderLineItem::class, mappedBy: 'userOrder', cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[Groups(['get_order'])]
    private Collection $orderLineItems;

    public function __construct()
    {
        $this->orderLineItems = new ArrayCollection();
    }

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

    /**
     * @return Collection<int, OrderLineItem>
     */
    public function getOrderLineItems(): Collection
    {
        return $this->orderLineItems;
    }

    public function addOrderLineItem(OrderLineItem $orderLineItem): static
    {
        if (!$this->orderLineItems->contains($orderLineItem)) {
            $this->orderLineItems->add($orderLineItem);
            $orderLineItem->setUserOrder($this);
        }

        return $this;
    }

    public function removeOrderLineItem(OrderLineItem $orderLineItem): static
    {
        // set the owning side to null (unless already changed)
        if ($this->orderLineItems->removeElement($orderLineItem) && $orderLineItem->getUserOrder() === $this) {
            $orderLineItem->setUserOrder(null);
        }

        return $this;
    }

    public function __toString(): string
    {
        // You can change this to whatever you want shown when it's used as a string
        return (string) ($this->name ?? $this->id);
    }
}
