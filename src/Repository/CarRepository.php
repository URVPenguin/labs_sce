<?php

namespace App\Repository;

use App\Entity\Car;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Car>
 */
class CarRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Car::class);
    }

    public function findCarsWithIdGreater(int $id): array
    {
        $qb = $this->createQueryBuilder('c');
        $qb->where($qb->expr()->gt('c.id', ':value'));
        $qb->setParameter('value', $id);
        return $qb->getQuery()->getResult();
    }

    public function findCarsWithName(string $name): array {
        $qb = $this->createQueryBuilder('c');
        $qb->where($qb->expr()->like('c.name', ':name'));
        $qb->setParameter('name', '%'.$name.'%');
        return $qb->getQuery()->getResult();
    }

    public function save(Car $entity, bool $flush = false): void {
        $this->getEntityManager()->persist($entity);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}
