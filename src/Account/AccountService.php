<?php

namespace Browsergame\Account;


use Symfony\Component\DependencyInjection\ContainerInterface;

class AccountService
{

    private ContainerInterface $container;

    public function __construct(ContainerInterface $container)
    {
        $this->container = $container;
    }


}