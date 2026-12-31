<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;
class BasketItemDto
{
    #[Assert\NoSuspiciousCharacters]
    #[Assert\Length(max:255)]
    #[Assert\Uuid]
    private string $bookId;

    #[Assert\Positive]
    private int $quantity;

    public function getBookId(): string
    {
        return $this->bookId;
    }

    public function setBookId(string $bookId): self
    {
        $this->bookId = $bookId;

        return $this;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function setQuantity(int $quantity): self
    {
        $this->quantity = $quantity;

        return $this;
    }

    public function increaseQuantity(int $amountToIncrease): self
    {
        $this->quantity += $amountToIncrease;

        return $this;
    }

    public function decreaseQuantity(int $amountToDecrease): self
    {
        $this->quantity -= $amountToDecrease;

        return $this;
    }
}
