<?php

namespace Browsergame\Controller;

use Browsergame\Entity\Account;
use Browsergame\Entity\Character;
use Browsergame\Repository\CharacterRepository;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;

class MasterController extends AbstractController
{

    /**
     * @var Account|null
     */
    public ?Account $account = null;
    /**
     * @var Character|null
     */
    public ?Character $character = null;

    public CharacterRepository $characterRepository;



    public function __construct(ContainerInterface $container, CharacterRepository $characterRepository)
    {
        $this->container = $container;
        $this->characterRepository = $characterRepository;

        $this->setContainer($container);
        $this->init();
        $this->validating();
        $this->postInit();
    }

    public function renderView(string $view, array $parameters = []): string
    {
        $parameters['account'] = $this->account;
        $parameters['character'] = $this->character;
        return parent::renderView($view, $parameters);
    }

    /**
     * @return void
     * Preparing and validating
     */
    private function init()
    {
        $this->account = $this->getAccount();
        $this->character = $this->getCharacter();
    }
    public function validating()
    {
//        $request_stack = $this->container->get('request_stack')->getCurrentRequest();
//
//        dump($request_stack->attributes->get('_route'));
//
//        if(!$this->getCharacter() && $request_stack->attributes->get('_route') !== 'character_create') {
//
//            return $this->redirectToRoute('character_create');
//
//        }

    }
    public function postInit()
    {

    }

    /**
     * @return |null
     * Name Convention
     */
    public function getAccount() {
        return $this->getUser();
    }

    /**
     * @return Character|null
     */
    public function getCharacter(): ?Character
    {
        if($this->account) {
            return $this->characterRepository->getCharacterByAccount($this->account);
        }
        return null;
    }




}