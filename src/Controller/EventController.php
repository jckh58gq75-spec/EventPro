<?php

namespace App\Controller;

use App\Entity\Event;
use App\Repository\EventRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/events')]
class EventController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/', name: 'app_events')]
    public function index(EventRepository $eventRepository, Request $request): Response
    {
        $search = $request->query->get('search', '');
        $category = $request->query->get('category', '');

        if ($search) {
            $events = $eventRepository->searchByTitle($search);
        } elseif ($category) {
            $events = $eventRepository->findByCategory($category);
        } else {
            $events = $eventRepository->findPublishedEvents();
        }

        return $this->render('event/index.html.twig', [
            'events' => $events,
            'search' => $search,
            'category' => $category,
        ]);
    }

    #[Route('/upcoming', name: 'app_events_upcoming')]
    public function upcoming(EventRepository $eventRepository): Response
    {
        $events = $eventRepository->findUpcomingEvents();

        return $this->render('event/upcoming.html.twig', [
            'events' => $events,
            'title' => 'Événements à venir',
        ]);
    }

    #[Route('/create', name: 'app_event_create')]
    public function create(Request $request): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $event = new Event();
        $submitted = false;

        if ($request->isMethod('POST')) {
            $event->setTitle($request->request->get('title'));
            $event->setDescription($request->request->get('description'));
            $event->setDate(new \DateTime($request->request->get('date')));
            $event->setPlace($request->request->get('place'));
            $event->setCapacity((int) $request->request->get('capacity'));
            $event->setPrice($request->request->get('price'));
            $event->setCategory($request->request->get('category'));
            $event->setIsPublished($request->request->has('isPublished'));

            $this->entityManager->persist($event);
            $this->entityManager->flush();

            $this->addFlash('success', 'L\'événement a été créé avec succès !');
            $submitted = true;
        }

        return $this->render('event/create.html.twig', [
            'event' => $event,
            'submitted' => $submitted,
            'title' => 'Créer un événement',
        ]);
    }

    #[Route('/{id}', name: 'app_event_show')]
    public function show(Event $event): Response
    {
        return $this->render('event/details.html.twig', [
            'event' => $event,
            'title' => $event->getTitle(),
        ]);
    }

    #[Route('/{id}/edit', name: 'app_event_edit')]
    public function edit(Event $event, Request $request): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $submitted = false;

        if ($request->isMethod('POST')) {
            $event->setTitle($request->request->get('title'));
            $event->setDescription($request->request->get('description'));
            $event->setDate(new \DateTime($request->request->get('date')));
            $event->setPlace($request->request->get('place'));
            $event->setCapacity((int) $request->request->get('capacity'));
            $event->setPrice($request->request->get('price'));
            $event->setCategory($request->request->get('category'));
            $event->setIsPublished($request->request->has('isPublished'));
            $event->setUpdatedAt(new \DateTime());

            $this->entityManager->flush();

            $this->addFlash('success', 'L\'événement a été modifié avec succès !');
            $submitted = true;
        }

        return $this->render('event/edit.html.twig', [
            'event' => $event,
            'submitted' => $submitted,
            'title' => 'Modifier l\'événement',
        ]);
    }

    #[Route('/{id}/delete', name: 'app_event_delete', methods: ['POST'])]
    public function delete(Event $event): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $this->entityManager->remove($event);
        $this->entityManager->flush();

        $this->addFlash('success', 'L\'événement a été supprimé avec succès !');

        return $this->redirectToRoute('app_events');
    }

    #[Route('/{id}/publish', name: 'app_event_publish')]
    public function publish(Event $event): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $event->setIsPublished(!$event->isIsPublished());
        $event->setUpdatedAt(new \DateTime());

        $this->entityManager->flush();

        $status = $event->isIsPublished() ? 'publié' : 'dépublié';
        $this->addFlash('success', "L'événement a été {$status} avec succès !");

        return $this->redirectToRoute('app_event_show', ['id' => $event->getId()]);
    }
}

