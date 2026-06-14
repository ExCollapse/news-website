<?php

namespace App\Repository;

use App\Entity\Article;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ArticleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Article::class);
    }

    public function findByFilters(string $search = '', string $sort = 'date', ?string $categoryId = null): array
    {
        $qb = $this->createQueryBuilder('a')
            ->leftJoin('a.category', 'c')
            ->addSelect('c');

        if ($search !== '') {
            $qb->andWhere('a.title LIKE :search')
               ->setParameter('search', '%' . $search . '%');
        }

        if ($categoryId !== null && $categoryId !== '') {
            $qb->andWhere('c.id = :categoryId')
               ->setParameter('categoryId', $categoryId);
        }

        if ($sort === 'title') {
            $qb->orderBy('a.title', 'ASC');
        } else {
            $qb->orderBy('a.createdAt', 'DESC');
        }

        return $qb->getQuery()->getResult();
    }
}