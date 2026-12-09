<?php

namespace App\Repository;

use App\Entity\Book;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Book>
 */
class BookRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Book::class);
    }

    //    /**
    //     * @return Book[] Returns an array of Book objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('b')
    //            ->andWhere('b.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('b.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Book
    //    {
    //        return $this->createQueryBuilder('b')
    //            ->andWhere('b.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }

    public function findByTitle(string $title): array
    {
        return $this->createQueryBuilder('b')
            ->where('b.title LIKE :title')
            ->setParameter('title', '%' . $title . '%')
            ->orderBy('b.title', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findByDate(\DateTimeImmutable $date): array
    {
        return $this->createQueryBuilder('b')
            ->where('b.publishAt <= :date')
            ->setParameter('date',  $date)
            ->getQuery()
            ->getResult();
    }

    public function findByCategory(string $category): array
    {
        return $this->createQueryBuilder('b')
            ->innerJoin('b.categories', 'c')
            ->where('c.name = :name')
            ->setParameter('name', $category)
            ->orderBy('b.id')
            ->getQuery()
            ->getResult();
    }
    // Dashboard
    public function countBooks(): int
    {
        return (int) $this->createQueryBuilder('b')
            ->select('COUNT(b.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countReservedBooks(): int
    {
        return (int) $this->createQueryBuilder('b')
            ->select('COUNT(DISTINCT b.id)')
            ->innerJoin('b.user', 'u')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countReservations(): int
    {
        return (int) $this->createQueryBuilder('b')
            ->select('COUNT(b.id)')
            ->innerJoin('b.user', 'u')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countUnreservedBooks(): int
    {
        return (int) $this->createQueryBuilder('b')
            ->select('COUNT(b.id)')
            ->leftJoin('b.user', 'u')
            ->andWhere('u.id IS NULL')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countBooksByCategory(): array
    {
        return $this->createQueryBuilder('b')
            ->select('c.name AS category')
            ->addSelect('COUNT(b.id) AS total')
            ->innerJoin('b.categories', 'c')
            ->groupBy('c.id') // TODO : regrouper par identifiant et nom de catégorie
            ->addGroupBy('c.name')
            ->orderBy('total', 'DESC') // TODO : trier par total décroissant, puis par nom croissant
            ->addOrderBy('c.name', 'ASC')
            ->getQuery()
            ->getScalarResult();
    }

    public function findTopReservedBooks(int $limit = 5): array
    {
        return $this->createQueryBuilder('b')
            ->innerJoin('b.user', 'u')
            ->addSelect('COUNT(u.id) AS top_reservation')
            ->groupBy('b.id')
            ->orderBy('top_reservation', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
