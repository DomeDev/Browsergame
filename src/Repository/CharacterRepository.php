<?php

namespace Browsergame\Repository;

use Browsergame\Entity\Account;
use Browsergame\Entity\Character;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Character>
 *
 * @method Character|null find($id, $lockMode = null, $lockVersion = null)
 * @method Character|null findOneBy(array $criteria, array $orderBy = null)
 * @method Character[]    findAll()
 * @method Character[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class CharacterRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Character::class);
    }

    public function save(Character $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Character $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * @param Account $account
     * @return Character|null
     * @throws NonUniqueResultException
     */
    public function getCharacterByAccount(Account $account): ?Character
    {
        $character = $this->createQueryBuilder('c')
            ->andWhere('c.account = :account')
            ->setParameter('account', $account)
            ->getQuery()
            ->getOneOrNullResult();
        if($character) {
            $stats = $character->getCharacterStats();
            $character->stats = $stats;
            $character = $this->calculateValues($character);
        }

        return $character;
    }

//    /**
//     * @return CharacterService[] Returns an array of CharacterService objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('c')
//            ->andWhere('c.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('c.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?CharacterService
//    {
//        return $this->createQueryBuilder('c')
//            ->andWhere('c.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
    private function calculateValues(mixed $character)
    {
        if($character->stats->getMana() > 0) {
            $character->stats->mana_progress = $character->stats->getMana() / $character->stats->getMaxMana() * 100;
        } else {
            $character->stats->mana_progress = 0;
        }

        if($character->stats->getHealth() > 0) {
            $character->stats->health_progress = $character->stats->getHealth() / $character->stats->getMaxHealth() * 100;
        } else {
            $character->stats->health_progress = 0;
        }

        if($character->stats->getActionpoints() > 0) {
            $character->stats->actionpoints_progress = $character->stats->getActionpoints() / $character->stats->getMaxActionpoints() * 100;
        } else {
            $character->stats->actionpoints_progress = 0;
        }

        return $character;
    }
}
