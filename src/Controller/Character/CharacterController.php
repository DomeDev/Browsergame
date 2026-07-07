<?php

namespace Browsergame\Controller\Character;

use Browsergame\Character\CharacterService;
use Browsergame\Controller\MasterController;
use Browsergame\Entity\Character;
use Browsergame\Repository\CharacterRepository;
use Psr\Container\ContainerInterface;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class CharacterController extends MasterController
{

    private CharacterService $characterService;

    public function __construct(ContainerInterface $container, CharacterRepository $characterRepository, CharacterService $characterService)
    {

        parent::__construct($container, $characterRepository);
        $this->characterService = $characterService;
    }

    #[Route('/character', name: 'character')]
    public function index()
    {
        return $this->redirectToRoute('character_overview');
    }

    #[Route('/character/overview', name: 'character_overview')]
    public function overview()
    {

        if (!$this->character) {
            return $this->redirectToRoute('character_create');
        }

        return $this->render('character/overview.html.twig', []);
    }

    #[Route('/character/create', name: 'character_create')]
    public function create(Request $request )
    {
        if ($this->character) {
            return $this->redirectToRoute('character_overview');
        }

        $form = $this->createCharacterForm();
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid()) {
            $character = $form->getData();
            $this->characterService->create($character, $this->account);

            return $this->redirectToRoute('character_overview');
        }

        return $this->render('character/create.html.twig', [
            'characterForm' => $form
        ]);

    }

    /**
     * @return FormInterface
     */
    private function createCharacterForm()
    {
        $characterEntity = new Character();
        return $this->createFormBuilder($characterEntity)
            ->add('name', TextType::class, ['label' => "Name", 'required' => true, 'attr' => ['maxlength' => 20, 'minlength' => 3]])
            ->add('race', ChoiceType::class, [
                'choices' => [
                    'Mensch' => '1',
                    'Elf' => '2',
                    'Zwerg' => '3',
                    'Ork' => '4',
                    'Goblin' => '5',
                    'Troll' => '6'
                ],
                'label' => "Rasse", 'required' => true
            ])
            ->add('gender', ChoiceType::class, [
                'choices' => [
                    'Frau' => '1',
                    'Mann' => '2'
                ],
                'label' => "Geschlecht", 'required' => true
            ])
            ->add('fraction', ChoiceType::class, [
                'choices' => [
                    'Allianz' => '1',
                    'Horde' => '2'
                ],
                'label' => "Fraktion", 'required' => true
            ])
            ->add('character-save', SubmitType::class, ['label' => "Charakter erstellen"])
            ->getForm();

    }
}