<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\RequestStack;

class Basket
{
    public function __construct(
        private RequestStack $requestStack,
    )
    {
        $this->requestStack->getSession()->set('basket', []);

    }

    public function addToBasket(object $book)
    {
        // Something along these lines, perhaps?
        // $this->requestStack->getSession()->get('basket')->add($book);
    }

    public function removeFromBasket(object $book)
    {

    }
}
