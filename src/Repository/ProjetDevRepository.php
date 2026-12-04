<?php

namespace App\Repository;

use App\Entity\ProjetDev;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ProjetDev>
 */
class ProjetDevRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ProjetDev::class);
    }

    /**
     * Recherche par filtre sur les projets : nom (mot-clé), durée maximale, et outil utilisé dans ses tâches.
     *
     * @return ProjetDev[]
     */
    public function findByFilters(?string $nom, ?int $dureeMax, ?string $outil): array
    {
        $qb = $this->createQueryBuilder('p')
            ->leftJoin('p.tasks', 't')
            ->distinct();

        if ($nom !== null && trim($nom) !== '') {
            $qb->andWhere('p.nomProjet LIKE :nom')
                ->setParameter('nom', '%' . trim($nom) . '%');
        }

        if ($dureeMax !== null && $dureeMax > 0) {
            $qb->andWhere('p.duree <= :dureeMax')
                ->setParameter('dureeMax', $dureeMax);
        }

        if ($outil !== null && trim($outil) !== '') {
            $qb->andWhere('p.outil LIKE :outil OR t.outil LIKE :outil')
                ->setParameter('outil', '%' . trim($outil) . '%');
        }

        return $qb->orderBy('p.id', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
