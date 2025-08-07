<?php

namespace App\Repository;

use App\Entity\Status;
use Doctrine\Persistence\ManagerRegistry;
use Experteam\ApiCrudBundle\Repository\TranslatableRepository;
use Symfony\Component\HttpFoundation\RequestStack;


/**
 * @method Status|null find($id, $lockMode = null, $lockVersion = null)
 * @method Status|null findOneBy(array $criteria, array $orderBy = null)
 * @method Status[]    findAll()
 * @method Status[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class StatusRepository extends TranslatableRepository
{
    public function __construct(ManagerRegistry $registry, RequestStack $requestStack)
    {
        parent::__construct($registry, Status::class, $requestStack);
    }


}