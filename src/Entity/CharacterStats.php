<?php

namespace Browsergame\Entity;

use Browsergame\Repository\CharacterStatsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CharacterStatsRepository::class)]
class CharacterStats
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(inversedBy: 'character_stats', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?character $character = null;

    #[ORM\Column]
    private ?int $level = null;

    #[ORM\Column]
    private ?int $experience = null;

    #[ORM\Column]
    private ?int $max_health = null;

    #[ORM\Column]
    private ?int $health = null;

    #[ORM\Column]
    private ?int $max_actionpoints = null;

    #[ORM\Column]
    private ?int $actionpoints = null;

    #[ORM\Column]
    private ?int $max_mana = null;

    #[ORM\Column]
    private ?int $mana = null;

    #[ORM\Column]
    private ?int $strength = null;

    #[ORM\Column]
    private ?int $dexterity = null;

    #[ORM\Column]
    private ?int $constitution = null;

    #[ORM\Column]
    private ?int $intelligence = null;

    #[ORM\Column]
    private ?int $wisdom = null;

    #[ORM\Column]
    private ?int $charisma = null;

    #[ORM\Column]
    private ?int $slash = null;

    #[ORM\Column]
    private ?int $blunt = null;

    #[ORM\Column]
    private ?int $pierce = null;

    #[ORM\Column]
    private ?int $fire = null;

    #[ORM\Column]
    private ?int $frost = null;

    #[ORM\Column]
    private ?int $lightning = null;

    #[ORM\Column]
    private ?int $poison = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCharacter(): ?character
    {
        return $this->character;
    }

    public function setCharacter(character $character): static
    {
        $this->character = $character;

        return $this;
    }

    public function getLevel(): ?int
    {
        return $this->level;
    }

    public function setLevel(int $level): static
    {
        $this->level = $level;

        return $this;
    }

    public function getExperience(): ?int
    {
        return $this->experience;
    }

    public function setExperience(int $experience): static
    {
        $this->experience = $experience;

        return $this;
    }

    public function getMaxHealth(): ?int
    {
        return $this->max_health;
    }

    public function setMaxHealth(int $max_health): static
    {
        $this->max_health = $max_health;

        return $this;
    }

    public function getHealth(): ?int
    {
        return $this->health;
    }

    public function setHealth(int $health): static
    {
        $this->health = $health;

        return $this;
    }

    public function getMaxActionpoints(): ?int
    {
        return $this->max_actionpoints;
    }

    public function setMaxActionpoints(int $max_actionpoints): static
    {
        $this->max_actionpoints = $max_actionpoints;

        return $this;
    }

    public function getActionpoints(): ?int
    {
        return $this->actionpoints;
    }

    public function setActionpoints(int $actionpoints): static
    {
        $this->actionpoints = $actionpoints;

        return $this;
    }

    public function getMaxMana(): ?int
    {
        return $this->max_mana;
    }

    public function setMaxMana(int $max_mana): static
    {
        $this->max_mana = $max_mana;

        return $this;
    }

    public function getMana(): ?int
    {
        return $this->mana;
    }

    public function setMana(int $mana): static
    {
        $this->mana = $mana;

        return $this;
    }

    public function getStrength(): ?int
    {
        return $this->strength;
    }

    public function setStrength(int $strength): static
    {
        $this->strength = $strength;

        return $this;
    }

    public function getDexterity(): ?int
    {
        return $this->dexterity;
    }

    public function setDexterity(int $dexterity): static
    {
        $this->dexterity = $dexterity;

        return $this;
    }

    public function getConstitution(): ?int
    {
        return $this->constitution;
    }

    public function setConstitution(int $constitution): static
    {
        $this->constitution = $constitution;

        return $this;
    }

    public function getIntelligence(): ?int
    {
        return $this->intelligence;
    }

    public function setIntelligence(int $intelligence): static
    {
        $this->intelligence = $intelligence;

        return $this;
    }

    public function getWisdom(): ?int
    {
        return $this->wisdom;
    }

    public function setWisdom(int $wisdom): static
    {
        $this->wisdom = $wisdom;

        return $this;
    }

    public function getCharisma(): ?int
    {
        return $this->charisma;
    }

    public function setCharisma(int $charisma): static
    {
        $this->charisma = $charisma;

        return $this;
    }

    public function getSlash(): ?int
    {
        return $this->slash;
    }

    public function setSlash(int $slash): static
    {
        $this->slash = $slash;

        return $this;
    }

    public function getBlunt(): ?int
    {
        return $this->blunt;
    }

    public function setBlunt(int $blunt): static
    {
        $this->blunt = $blunt;

        return $this;
    }

    public function getPierce(): ?int
    {
        return $this->pierce;
    }

    public function setPierce(int $pierce): static
    {
        $this->pierce = $pierce;

        return $this;
    }

    public function getFire(): ?int
    {
        return $this->fire;
    }

    public function setFire(int $fire): static
    {
        $this->fire = $fire;

        return $this;
    }

    public function getFrost(): ?int
    {
        return $this->frost;
    }

    public function setFrost(int $frost): static
    {
        $this->frost = $frost;

        return $this;
    }

    public function getLightning(): ?int
    {
        return $this->lightning;
    }

    public function setLightning(int $lightning): static
    {
        $this->lightning = $lightning;

        return $this;
    }

    public function getPoison(): ?int
    {
        return $this->poison;
    }

    public function setPoison(int $poison): static
    {
        $this->poison = $poison;

        return $this;
    }
}
