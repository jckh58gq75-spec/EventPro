<?php

namespace App\Repository;

use App\Entity\Event;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Event>
 */
class EventRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Event::class);
    }

    /**
     * Find all published events ordered by date
     */
    public function findPublishedEvents(): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.isPublished = :published')
            ->setParameter('published', true)
            ->orderBy('e.date', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find upcoming events only
     */
    public function findUpcomingEvents(): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.date >= :now')
            ->andWhere('e.isPublished = :published')
            ->setParameter('now', new \DateTime())
            ->setParameter('published', true)
            ->orderBy('e.date', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find events by category
     */
    public function findByCategory(string $category): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.category = :category')
            ->andWhere('e.isPublished = :published')
            ->setParameter('category', $category)
            ->setParameter('published', true)
            ->orderBy('e.date', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Search events by title
     */
    public function searchByTitle(string $search): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.title LIKE :search')
            ->andWhere('e.isPublished = :published')
            ->setParameter('search', '%' . $search . '%')
            ->setParameter('published', true)
            ->orderBy('e.date', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find all events (admin view)
     */
    public function findAllOrdered(): array
    {
        return $this->createQueryBuilder('e')
            ->orderBy('e.date', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find events by place
     */
    public function findByPlace(string $place): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.place = :place')
            ->andWhere('e.isPublished = :published')
            ->setParameter('place', $place)
            ->setParameter('published', true)
            ->orderBy('e.date', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Get events count by category
     */
    public function countByCategory(): array
    {
        return $this->createQueryBuilder('e')
            ->select('e.category, COUNT(e.id) as count')
            ->andWhere('e.isPublished = :published')
            ->setParameter('published', true)
            ->groupBy('e.category')
            ->getQuery()
            ->getResult();
    }
}

