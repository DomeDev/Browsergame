<?php

namespace Browsergame\Twig\Extension;

use Browsergame\Twig\Runtime\TwigUtilityRuntime;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Twig\TwigFunction;

class TwigUtilityExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            // If your filter generates SAFE HTML, you should add a third
            // parameter: ['is_safe' => ['html']]
            // Reference: https://twig.symfony.com/doc/3.x/advanced.html#automatic-escaping
            new TwigFilter('getCurrentAction', [TwigUtilityRuntime::class, 'getCurrentAction']),
            new TwigFilter('getCurrentController', [TwigUtilityRuntime::class, 'getCurrentController']),
        ];
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('getCurrentAction', [TwigUtilityRuntime::class, 'getCurrentAction']),
            new TwigFunction('getCurrentController', [TwigUtilityRuntime::class, 'getCurrentController']),
        ];
    }
}
