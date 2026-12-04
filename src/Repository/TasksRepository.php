<?php

namespace App\Repository;

use App\Entity\Tasks;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Tasks>
 */
class TasksRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Tasks::class);
    }

    /**
     * Retourne les outils les plus utilisés sur l'ensemble des tâches.
     *
     * @return array<int, array{outil: string, total: int}>
     */
    public function getOutilsStats(): array
    {
        return $this->createQueryBuilder('t')
            ->select('t.outil AS outil, COUNT(t.id) AS total')
            ->groupBy('t.outil')
            ->orderBy('total', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
