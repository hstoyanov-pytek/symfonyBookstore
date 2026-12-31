<?php

namespace App\Entity;

use App\Repository\OrderRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: OrderRepository::class)]
#[ORM\Table(name: '`order`')]
class Order
{
    #[ORM\Id]
    #[ORM\Column]
    #[ORM\GeneratedValue(strategy: 'CUSTOM')]
    #[ORM\CustomIdGenerator('doctrine.uuid_generator')]
    private ?string $id = null;

    /**
     * @var Collection<int, OrderItem>
     */
    #[ORM\ManyToMany(targetEntity: OrderItem::class)]
    private Collection $orderItems;

    public function __construct()
    {
        $this->orderItems = new ArrayCollection();
    }

      public function getId(): ?string
    {
        return $this->id;
    }

      /**
       * @return Collection<int, OrderItem>
       */
      public function getOrderItems(): Collection
      {
          return $this->orderItems;
      }

      public function addOrderItem(OrderItem $orderItem): static
      {
          if (!$this->orderItems->contains($orderItem))
          {
              $this->orderItems->add($orderItem);
          }

          return $this;
      }

      public function removeOrderItem(OrderItem $orderItem): static
      {
          $this->orderItems->removeElement($orderItem);

          return $this;
      }
}
