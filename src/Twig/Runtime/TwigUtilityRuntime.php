<?php

namespace Browsergame\Twig\Runtime;

use Symfony\Component\HttpFoundation\RequestStack;
use Twig\Extension\RuntimeExtensionInterface;

class TwigUtilityRuntime implements RuntimeExtensionInterface
{
    /**
     * @var RequestStack
     */
    private RequestStack $requestStack;

    public function __construct(RequestStack $requestStack)
    {

        $this->requestStack = $requestStack;
    }

    /**
     * @return mixed|null
     */
    public function getCurrentAction(): ?string
    {
        $request = $this->requestStack->getCurrentRequest();
        if (null !== $request) {
            $pattern = "#::([a-zA-Z]*)#";
            $matches = [];
            preg_match($pattern, $request->get('_controller'), $matches);

            return $matches[1];
        }

        return null;
    }

    /**
     * @return string|null
     */
    public function getCurrentController(): ?string
    {
        $request = $this->requestStack->getCurrentRequest();

        if (null !== $request) {
            $pattern = "#Controller\\\([a-zA-Z]*)#";
            $matches = [];
            preg_match($pattern, $request->get('_controller'), $matches);

            return strtolower($matches[1]);
        }

        return null;
    }
}
