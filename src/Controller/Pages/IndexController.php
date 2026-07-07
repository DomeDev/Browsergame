<?php

namespace Browsergame\Controller\Pages;


use Browsergame\Controller\MasterController;
use Symfony\Component\Routing\Annotation\Route;

class IndexController extends MasterController
{

    #[Route('/', name: 'index')]
    public function index() {

        if($this->getUser()) {
            return $this->forward('Browsergame\Controller\Character\CharacterController::overview');
        } else {
            return $this->render('pages/index/index-guest.html.twig', []);
        }

    }
}