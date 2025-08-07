<?php

namespace App\Repository;

use App\Entity\DelegationType;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;


/**
 * @method DelegationType|null find($id, $lockMode = null, $lockVersion = null)
 * @method DelegationType|null findOneBy(array $criteria, array $orderBy = null)
 * @method DelegationType[]    findAll()
 * @method DelegationType[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class DelegationTypeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, DelegationType::class);
    }


}