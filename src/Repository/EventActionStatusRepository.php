<?php

namespace App\Repository;

use App\Entity\EventActionStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Throwable;


/**
 * @method EventActionStatus|null find($id, $lockMode = null, $lockVersion = null)
 * @method EventActionStatus|null findOneBy(array $criteria, array $orderBy = null)
 * @method EventActionStatus[]    findAll()
 * @method EventActionStatus[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class EventActionStatusRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, EventActionStatus::class);
    }

    /**
     * @param string $eventCode
     * @param string $actionCode
     * @return EventActionStatus|null
     */
    public function findOneByEventActionStatus(string $eventCode, string $actionCode): ?EventActionStatus
    {
        $qb = $this->createQueryBuilder('a');
        $qb
            ->join('a.event','b')
            ->join('a.action','c')
            ->leftjoin('a.status','d')
            ->where('b.code = :eventCode')
            ->andWhere('c.code = :actionCode')
            ->setMaxResults(1)
            ->setParameters([
                'eventCode' => $eventCode,
                'actionCode' => $actionCode,
            ]);

        try {
            return $qb->getQuery()->getSingleResult();
        } catch (Throwable $e) {
            return null;
        }

    }

}