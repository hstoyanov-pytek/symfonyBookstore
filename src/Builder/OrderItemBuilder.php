<?php

namespace App\Builder;

use App\Dto\BasketItemDto;
use App\Entity\Book;
use App\Entity\OrderItem;
use App\Repository\BookRepository;

class OrderItemBuilder
{
    private Book $book;

    public function build(BasketItemDto $dto): OrderItem
    {
        return new OrderItem()
            ->setQuantity($dto->getQuantity())
            ->setBook($this->book)
        ;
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
}
