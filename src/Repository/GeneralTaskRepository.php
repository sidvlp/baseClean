<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\CleaningRota;
use App\Entity\GeneralTask;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<GeneralTask>
 */
class GeneralTaskRepository extends ServiceEntityRepository
{
    public function __construct(
        ManagerRegistry $registry,
    ) {
        parent::__construct($registry, GeneralTask::class);
    }

    public function save(GeneralTask $generalTask): void
    {
        $this->getEntityManager()->persist($generalTask);
        $this->getEntityManager()->flush();
    }

    public function delete(GeneralTask $generalTask): void
    {
        $this->getEntityManager()->remove($generalTask);
        $this->getEntityManager()->flush();
    }

    /**
     * @return GeneralTask[]
     */
    public function findUnassignedForCleaningRota(CleaningRota $rota): array
    {
        $result = $this->createQueryBuilder('gt')
            ->where('gt.id NOT IN (
            SELECT IDENTITY(t.generalTask)
            FROM App\Entity\Task t
            WHERE t.cleaningRota = :rota
        )')
            ->setParameter('rota', $rota)
            ->getQuery()
            ->getResult();

        return array_filter(\is_array($result) ? $result : [], fn ($item) => $item instanceof GeneralTask);
    }
}
