<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\FlatMate;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\Exception;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

/**
 * @extends ServiceEntityRepository<FlatMate>
 */
class FlatMateRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    public function __construct(
        ManagerRegistry $registry
    ) {
        parent::__construct($registry, FlatMate::class);
    }

    public function save(FlatMate $flatMate): void
    {
        $this->getEntityManager()->persist($flatMate);
        $this->getEntityManager()->flush();
    }

    public function delete(FlatMate $flatMate): void
    {
        $this->getEntityManager()->remove($flatMate);
        $this->getEntityManager()->flush();
    }

    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof FlatMate) {
            throw new \LogicException('Unsupported user type: '.get_debug_type($user));
        }
        $user->setPassword($newHashedPassword);

        $this->getEntityManager()->flush();
    }

    /**
     * @throws Exception
     */
    public function countAdmins(): int
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = <<<'SQL'
        SELECT COUNT(*) FROM flat_mate
        WHERE roles @> '["ROLE_ADMIN_FLATMATE"]'
    SQL;

        $result = $conn->executeQuery($sql)->fetchOne();
        if (!is_numeric($result)) {
            throw new \RuntimeException('Expected numeric result');
        }

        return (int) $result;
    }
}
