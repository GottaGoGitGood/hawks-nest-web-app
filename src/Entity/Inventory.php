<?php

namespace App\Entity;

use App\Repository\InventoryRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: InventoryRepository::class)]
class Inventory implements \Stringable
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['get_order'])]
    private ?string $name = null;

    #[ORM\Column(length: 255)]
    #[Groups(['get_order'])]
    private ?string $brand = null;

    #[ORM\Column(length: 255)]
    #[Groups(['get_order'])]
    private ?string $category = null;

    #[ORM\Column(length: 255)]
    #[Groups(['get_order'])]
    private ?string $description = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['get_order'])]
    private ?string $allergens = null;

    #[ORM\Column]
    #[Groups(['get_order'])]
    private ?int $onHand = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Groups(['get_order'])]
    private ?\DateTime $expirationDate = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['get_order'])]
    private ?string $diet = null;

    #[ORM\Column(length: 255)]
    #[Groups(['get_order'])]
    private ?string $sku = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getBrand(): ?string
    {
        return $this->brand;
    }

    public function setBrand(string $brand): static
    {
        $this->brand = $brand;

        return $this;
    }

    public function getCategory(): ?string
    {
        return $this->category;
    }

    public function setCategory(string $category): static
    {
        $this->category = $category;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getAllergens(): ?string
    {
        return $this->allergens;
    }

    public function setAllergens(?string $allergens): static
    {
        $this->allergens = $allergens;

        return $this;
    }

    public function getOnHand(): ?int
    {
        return $this->onHand;
    }

    public function setOnHand(int $onHand): static
    {
        $this->onHand = $onHand;

        return $this;
    }

    public function getExpirationDate(): ?\DateTime
    {
        return $this->expirationDate;
    }

    public function setExpirationDate(\DateTime $expirationDate): static
    {
        $this->expirationDate = $expirationDate;

        return $this;
    }

    public function getDiet(): ?string
    {
        return $this->diet;
    }

    public function setDiet(?string $diet): static
    {
        $this->diet = $diet;

        return $this;
    }

    public function getSku(): ?string
    {
        return $this->sku;
    }

    public function setSku(?string $sku): static
    {
        $this->sku = $sku;

        return $this;
    }

    public function __toString(): string
    {
        // You can change this to whatever you want shown when it's used as a string
        return (string) ($this->name ?? $this->id);
    }
}
