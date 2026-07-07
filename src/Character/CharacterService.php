<?php

namespace Browsergame\Character;

use Browsergame\Account\AccountService;
use Browsergame\Repository\CharacterRepository;

class CharacterService
{

    private CharacterRepository $characterRepository;
    /**
     * @var AccountService
     */
    private AccountService $accountService;

    public function __construct(CharacterRepository $characterRepository, AccountService $account)
    {
        $this->characterRepository = $characterRepository;
        $this->accountService = $account;
    }

    /**
     * @param $character
     * @param $account
     * @return void
     */
    public function create($character, $account)
    {
        $character->setAccount($account);



        $this->characterRepository->save($character, true);
    }

}