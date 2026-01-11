<?php

namespace App\Controller;

use App\Entity\Event;
use App\Repository\EventRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/dashboard')]
class DashboardController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/', name: 'app_dashboard')]
    public function index(EventRepository $eventRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $user = $this->getUser();
        $isAdmin = $user && in_array('ROLE_ADMIN', $user->getRoles());

        if ($isAdmin) {
            // Admin sees all events
            $events = $eventRepository->findAllOrdered();
        } else {
            // Regular user sees only their events (if we had user-event relationship)
            $events = [];
        }

        $stats = [
            'totalEvents' => count($eventRepository->findAll()),
            'publishedEvents' => count($eventRepository->findPublishedEvents()),
            'upcomingEvents' => count($eventRepository->findUpcomingEvents()),
        ];

        return $this->render('dashboard/index.html.twig', [
            'events' => $events,
            'stats' => $stats,
            'isAdmin' => $isAdmin,
            'title' => 'Tableau de bord - EventPro',
        ]);
    }

    #[Route('/events', name: 'app_dashboard_events')]
    public function events(EventRepository $eventRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $events = $eventRepository->findAllOrdered();

        return $this->render('dashboard/events.html.twig', [
            'events' => $events,
            'title' => 'Gérer les événements - EventPro',
        ]);
    }

    #[Route('/stats', name: 'app_dashboard_stats')]
    public function stats(EventRepository $eventRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $stats = [
            'totalEvents' => count($eventRepository->findAll()),
            'publishedEvents' => count($eventRepository->findPublishedEvents()),
            'upcomingEvents' => count($eventRepository->findUpcomingEvents()),
            'byCategory' => $eventRepository->countByCategory(),
        ];

        return $this->render('dashboard/stats.html.twig', [
            'stats' => $stats,
            'title' => 'Statistiques - EventPro',
        ]);
    }
}

