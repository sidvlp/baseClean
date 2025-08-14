<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\CleaningRota;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<CleaningRota>
 */
class CleaningRotaRepository extends ServiceEntityRepository
{
    public function __construct(
        ManagerRegistry $registry,
    ) {
        parent::__construct($registry, CleaningRota::class);
    }

    public function save(CleaningRota $cleaningRota): void
    {
        $this->getEntityManager()->persist($cleaningRota);
        $this->getEntityManager()->flush();
    }

    public function delete(CleaningRota $cleaningRota): void
    {
        $this->getEntityManager()->remove($cleaningRota);
        $this->getEntityManager()->flush();
    }

    public function findByDate(\DateTimeImmutable $date): ?CleaningRota
    {
        $startOfDay = $date->setTime(0, 0);
        $endOfDay   = $date->setTime(23, 59, 59);

        $result = $this->createQueryBuilder('r')
            ->andWhere('r.dateValidFrom <= :endOfDay')
            ->andWhere('r.dateValidUntil >= :startOfDay')
            ->setParameter('startOfDay', $startOfDay)
            ->setParameter('endOfDay', $endOfDay)
            ->getQuery()
            ->getOneOrNullResult();

        if ($result instanceof CleaningRota) {
            return $result;
        }

        return null;
    }

    /**
     * @return array<CleaningRota>
     */
    public function findAllDatesSorted(): array
    {
        $result = $this->createQueryBuilder('r')
            ->orderBy('r.dateValidFrom', 'ASC')
            ->getQuery()
            ->getResult();

        return array_filter(\is_array($result) ? $result : [], fn ($item) => $item instanceof CleaningRota);
    }

    public function findOverlappingPeriod(
        \DateTimeImmutable $start,
        \DateTimeImmutable $end,
        ?CleaningRota $excludeRota = null
    ): bool {
        $qb = $this->createQueryBuilder('r')
            ->where('r.dateValidFrom <= :end')
            ->andWhere('r.dateValidUntil >= :start')
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->setMaxResults(1);

        if ($excludeRota !== null) {
            $qb->andWhere('r.id != :excludeId')
                ->setParameter('excludeId', $excludeRota->getId());
        }

        $result = $qb->getQuery()->getResult();
        // expliziter vergleich, getoneornullresult, schauen was bei null rauskommt
        if ($result) {
            return true;
        }

        return false;
    }

    public function getPreviousCleaningRota(CleaningRota $cleaningRota): ?CleaningRota
    {
        $result = $this->createQueryBuilder('r')
            ->where('r.dateValidFrom < :currentStart')
            ->setParameter('currentStart', $cleaningRota->getDateValidFrom())
            ->orderBy('r.dateValidFrom', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        if ($result instanceof CleaningRota) {
            return $result;
        }

        return null;
    }

    public function getNextCleaningRota(CleaningRota $cleaningRota): ?CleaningRota
    {
        $result = $this->createQueryBuilder('r')
            ->where('r.dateValidFrom > :currentStart')
            ->setParameter('currentStart', $cleaningRota->getDateValidFrom())
            ->orderBy('r.dateValidFrom', 'ASC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        if ($result instanceof CleaningRota) {
            return $result;
        }

        return null;
    }
}
