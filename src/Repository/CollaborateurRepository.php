<?php

namespace App\Repository;

use App\Entity\Collaborateur;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class CollaborateurRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Collaborateur::class);
    }

    public function search(string $query, ?string $statut = null, ?int $poleId = null): array
    {
        $qb = $this->createQueryBuilder('c')
            ->leftJoin('c.pole', 'p')
            ->addSelect('p');

        if ($query) {
            $qb->andWhere('c.nom LIKE :q OR c.prenom LIKE :q OR c.matricule LIKE :q OR c.poste LIKE :q')
                ->setParameter('q', '%' . $query . '%');
        }

        if ($statut) {
            $qb->andWhere('c.statut = :statut')->setParameter('statut', $statut);
        }

        if ($poleId) {
            $qb->andWhere('p.id = :poleId')->setParameter('poleId', $poleId);
        }

        return $qb->orderBy('c.nom', 'ASC')->getQuery()->getResult();
    }

    public function countByStatut(): array
    {
        return $this->createQueryBuilder('c')
            ->select('c.statut, COUNT(c.id) as total')
            ->groupBy('c.statut')
            ->getQuery()
            ->getResult();
    }

    public function countByPole(): array
    {
        return $this->createQueryBuilder('c')
            ->select('p.nom as pole, COUNT(c.id) as total')
            ->leftJoin('c.pole', 'p')
            ->groupBy('p.nom')
            ->getQuery()
            ->getResult();
    }
}
