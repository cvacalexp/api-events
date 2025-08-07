<?php

namespace App\Repository;

use App\Entity\Action;
use Doctrine\Persistence\ManagerRegistry;
use Experteam\ApiCrudBundle\Repository\TranslatableRepository;
use Symfony\Component\HttpFoundation\RequestStack;


/**
 * @method Action|null find($id, $lockMode = null, $lockVersion = null)
 * @method Action|null findOneBy(array $criteria, array $orderBy = null)
 * @method Action[]    findAll()
 * @method Action[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ActionRepository extends TranslatableRepository
{
    public function __construct(ManagerRegistry $registry, RequestStack $requestStack)
    {
        parent::__construct($registry, Action::class, $requestStack);
    }


}