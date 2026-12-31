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

    public function addToBasket(BasketItemDto $item)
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
        $this->requestStack->getSession()->set('basket', $basket);
    }

    public function removeFromBasket(BasketItemDto $item)
    {

    }

    public function getBasket(): array
    {
        return $this->requestStack->getSession()->get('basket', []);
    }
}
