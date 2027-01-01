<?php

declare(strict_types=1);

namespace App\Controller;

use App\Booking\BookingDraft;
use App\Booking\BookingType;
use App\Entity\Booking;
use App\Message\BookingMade;
use App\Security\BookingVoter;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsCsrfTokenValid;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/bookings')]
final class BookingController extends AbstractController
{
    public function __construct(private readonly EntityManagerInterface $entities) {}

    #[Route('/new', name: 'booking_new', methods: ['GET', 'POST'])]
    public function new(Request $request, MessageBusInterface $bus): Response
    {
        $draft = new BookingDraft();
        $form = $this->createForm(BookingType::class, $draft)->handleRequest($request);
        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->render('bookings/new.html.twig', ['form' => $form]);
        }
        $booking = new Booking(
            (string) $draft->room,
            (string) $draft->title,
            (string) $this->getUser()?->getUserIdentifier(),
            $draft->startsAt ?? throw new \LogicException(),
            $draft->endsAt ?? throw new \LogicException(),
        );
        $this->entities->persist($booking);
        $this->entities->flush();
        $bus->dispatch(new BookingMade((int) $booking->id));
        $this->addFlash('notice', 'The room is yours!');

        return $this->redirectToRoute('rooms', status: Response::HTTP_SEE_OTHER);
    }

    #[Route('/{id}/cancel', name: 'booking_cancel', methods: ['POST'])]
    #[IsGranted(BookingVoter::CANCEL, 'booking')]
    #[IsCsrfTokenValid('cancel')]
    public function cancel(Booking $booking): Response
    {
        $booking->cancel();
        $this->entities->flush();

        return $this->redirectToRoute('rooms', status: Response::HTTP_SEE_OTHER);
    }
}
