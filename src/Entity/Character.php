<?php

namespace Browsergame\Entity;

use Browsergame\Repository\CharacterRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: CharacterRepository::class)]
#[ORM\Table(name: '`character`')]
#[UniqueEntity(fields: ['name'], message: 'There is already an character with this name')]
class Character
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column]
    private ?int $race = null;

    #[ORM\Column]
    private ?int $gender = null;

    #[ORM\Column]
    private ?int $fraction = null;

    #[ORM\OneToOne(inversedBy: 'characters', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?Account $account = null;

    #[ORM\Column]
    private ?int $money = null;

    #[ORM\OneToOne(mappedBy: 'character', cascade: ['persist', 'remove'])]
    private ?CharacterStats $character_stats = null;


    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getRace(): ?int
    {
        return $this->race;
    }

    public function setRace(int $race): self
    {
        $this->race = $race;

        return $this;
    }

    public function getGender(): ?int
    {
        return $this->gender;
    }

    public function setGender(int $gender): self
    {
        $this->gender = $gender;

        return $this;
    }

    public function getFraction(): ?int
    {
        return $this->fraction;
    }

    public function setFraction(int $fraction): self
    {
        $this->fraction = $fraction;

        return $this;
    }

    public function getAccount(): ?Account
    {
        return $this->account;
    }

    public function setAccount(Account $account): self
    {
        $this->account = $account;

        return $this;
    }

    public function getMoney(): ?int
    {
        return $this->money;
    }

    public function setMoney(int $money): static
    {
        $this->money = $money;

        return $this;
    }
    public function getCharacterStats(): ?CharacterStats
    {
        return $this->character_stats;
    }

    public function setCharacterStats(CharacterStats $character_stats): static
    {
        // set the owning side of the relation if necessary
        if ($character_stats->getCharacter() !== $this) {
            $character_stats->setCharacter($this);
        }

        $this->character_stats = $character_stats;

        return $this;
    }
    
}
