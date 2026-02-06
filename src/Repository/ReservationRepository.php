<?php

namespace App\Repository;

use App\Entity\Reservation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Reservation>
 */
class ReservationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Reservation::class);
    }

    public function findOverlappingReservation(Reservation $reservation): ?Reservation
    {
        $qb = $this->createQueryBuilder('r')
            ->andWhere('r.room = :room')
            ->setParameter('room', $reservation->getRoom())

            ->andWhere('r.startTime < :newEndTime')
            ->andWhere('r.endTime > :newStartTime')
            ->setParameter('newStartTime', $reservation->getStartTime())
            ->setParameter('newEndTime', $reservation->getEndTime())

            ->andWhere('r.status != :cancelledStatus')
            ->setParameter('cancelledStatus', \App\Enum\Status::Cancelled);

        if ($reservation->getId()) {
            $qb->andWhere('r.id != :currentId')
               ->setParameter('currentId', $reservation->getId());
        }

        return $qb->setMaxResults(1)->getQuery()->getOneOrNullResult();
    }

//    /**
//     * @return Reservation[] Returns an array of Reservation objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('r')
//            ->andWhere('r.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('r.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Reservation
//    {
//        return $this->createQueryBuilder('r')
//            ->andWhere('r.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
