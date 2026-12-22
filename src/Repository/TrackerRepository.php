<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Repository;

use App\Entity\Tracker;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Tracker>
 */
class TrackerRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Tracker::class);
    }

    // Méthode pour récupérer les trackers paginés
    public function findPaginated(int $page = 0, int $limit = 50): array
    {
        return $this->createQueryBuilder('t')
            ->orderBy('t.dateTime', 'DESC')
            ->setFirstResult($page * $limit)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    // Méthode pour compter le total des trackers
    public function countAll(): int
    {
        return (int) $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    // Méthode pour récupérer tous les trackers avec filtres optionnels
    public function findByFilters(?string $username = null, ?string $measure = null, ?\DateTimeInterface $from = null, ?\DateTimeInterface $to = null): array
    {
        $qb = $this->createQueryBuilder('t')
            ->orderBy('t.dateTime', 'DESC');

        if ($username !== null) {
            $qb->andWhere('t.username = :username')
                ->setParameter('username', $username);
        }

        if ($measure !== null) {
            $qb->andWhere('t.measure = :measure')
                ->setParameter('measure', $measure);
        }

        if ($from !== null) {
            $qb->andWhere('t.dateTime >= :from')
                ->setParameter('from', $from);
        }

        if ($to !== null) {
            $qb->andWhere('t.dateTime <= :to')
                ->setParameter('to', $to);
        }

        return $qb->getQuery()->getResult();
    }

    // Méthode pour supprimer tous les trackers (utilisée après traitement)
    public function deleteAll(): void
    {
        $this->createQueryBuilder('t')
            ->delete()
            ->getQuery()
            ->execute();
    }
}
