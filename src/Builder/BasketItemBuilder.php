<?php

namespace App\Builder;

use App\Dto\BasketItemDto;
use App\Entity\BasketItem;
use App\Entity\Book;

class BasketItemBuilder
{
    private Book $book;

    public function build(BasketItemDto $dto): BasketItem
    {
        return new BasketItem()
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
