<?php

namespace App\Twig;

use Symfony\Component\HttpFoundation\RequestStack;
use Twig\Attribute\AsTwigFunction;

final class GetExtension
{
    public function __construct(
        private RequestStack $request,
    ) {
    }

    #[AsTwigFunction('get')]
    public function getNavParameter(): string
    {
        $test = $this->request->getCurrentRequest();
        return $test;
    }
}
