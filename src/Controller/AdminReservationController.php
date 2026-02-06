<?php

namespace App\Controller;

use App\Entity\Reservation;
use App\Enum\Status;
use App\Form\ReservationType;
use App\Repository\ReservationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormError;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/reservation')]
final class AdminReservationController extends AbstractController
{
 #[Route('/new', name: 'admin_app_reservation_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager,
        ReservationRepository $reservationRepository
    ): Response
    {
        $reservation = new Reservation();
        $form = $this->createForm(ReservationType::class, $reservation);
        $form->handleRequest($request);

        $reservation->setStatus(Status::Confirmed);

        if ($form->isSubmitted() && $form->isValid()) {

            $conflict = $reservationRepository->findOverlappingReservation($reservation);

            if ($conflict) {
                $errorMsg = sprintf(
                    'Room "%s" is already booked for this time (Reservation #%d).',
                    $reservation->getRoom()->getName(),
                    $conflict->getId()
                );
                $form->addError(new FormError($errorMsg));
            } else {
                $entityManager->persist($reservation);
                $entityManager->flush();

                $this->addFlash('success', 'Reservation created successfully!');

                return $this->redirectToRoute('app_reservation_index', [], Response::HTTP_SEE_OTHER);
            }
        }

        return $this->render('reservation/new.html.twig', [
            'reservation' => $reservation,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_app_reservation_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        Reservation $reservation,
        EntityManagerInterface $entityManager,
        ReservationRepository $reservationRepository
    ): Response
    {
        $form = $this->createForm(ReservationType::class, $reservation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            // --- ПЕРЕВІРКА НАКЛАДАННЯ (та сама логіка) ---
            $conflict = $reservationRepository->findOverlappingReservation($reservation);

            if ($conflict) {
                $form->addError(new FormError('This time slot conflicts with another reservation in the same room.'));
            } else {
                $entityManager->flush();

                $this->addFlash('success', 'Reservation updated successfully!');
                return $this->redirectToRoute('app_reservation_index', [], Response::HTTP_SEE_OTHER);
            }
        }

        return $this->render('reservation/edit.html.twig', [
            'reservation' => $reservation,
            'form' => $form,
            'liveStatus' => $reservation->getLiveStatus(),
        ]);
    }

    #[Route('/{id}', name: 'app_reservation_delete', methods: ['POST'])]
    public function delete(Request $request, Reservation $reservation, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$reservation->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($reservation);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_reservation_index', [], Response::HTTP_SEE_OTHER);
    }
}
