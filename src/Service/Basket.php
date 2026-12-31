<?php

namespace App\Service;

use App\Dto\BasketItemDto;
use App\Entity\OrderItem;
use Symfony\Component\HttpFoundation\RequestStack;

class Basket
{
    public function __construct(
        private RequestStack $requestStack,
    )
    {
    }

    public function addToBasket(BasketItemDto $item): void
    {
        $basket = $this->getBasket();
        $existingItemKey = array_find_key($basket, function(BasketItemDto $currentItem) use($item){
            return $currentItem->getBookId() === $item->getBookId();
        });

        if(null !== $existingItemKey)
        {
            $existingItem = $basket[$existingItemKey];
            $existingItem->increaseQuantity($item->getQuantity());
        }
        else
        {
            $basket[] = $item;
        }

        $this->saveBasket($basket);
    }

    public function updateBasket(BasketItemDto $item): void
    {
        $basket = $this->getBasket();
        $existingItemKey = array_find_key($basket, function(BasketItemDto $currentItem) use($item){
            return $currentItem->getBookId() === $item->getBookId();
        });

        if(null !== $existingItemKey)
        {
            $existingItem = $basket[$existingItemKey];
            $existingItem->setQuantity($item->getQuantity());
        }

        $this->saveBasket($basket);
    }


    public function removeFromBasket(BasketItemDto $item): void
    {

    }

    public function getBasket(): array
    {
        return $this->requestStack->getSession()->get('basket', []);
    }

    private function saveBasket(array $basket): void
    {
        $this->requestStack->getSession()->set('basket', $basket);
    }
}
