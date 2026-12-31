<?php

namespace App\Entity;

use App\Entity\Book;
use Exception;

class BasketItem
{
    private Book $book;

    private int $quantity;

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function setQuantity(int $quantity): self
    {
        $this->quantity = $quantity;

        return $this;
    }

    public function getBook(): Book
    {
        return $this->book;
    }

    public function setBook(Book $book): self
    {
        $this->book = $book;

        return $this;
    }

    public function getTotalPrice(): float
    {
        if(null === $this->book)
            throw new Exception("No book found");

        return $this->book->getPrice() * $this->quantity;
    }
}
