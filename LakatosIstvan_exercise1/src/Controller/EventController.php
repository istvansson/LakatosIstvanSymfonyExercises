<?php

namespace App\Controller;

use App\Entity\Event;
use App\Form\EventType;
use App\Service\FileUploader;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class EventController extends AbstractController
{
    // 1. DASHBOARD - Az összes esemény kilistázása
    #[Route('/', name: 'event_dashboard')]
    public function index(EntityManagerInterface $em): Response
    {
        $events = $em->getRepository(Event::class)->findAll();

        return $this->render('event/index.html.twig', [
            'events' => $events,
        ]);
    }

    // 2. CREATE - Új esemény hozzáadása képfeltöltéssel
    #[Route('/event/new', name: 'event_create')]
    public function create(Request $request, EntityManagerInterface $em, FileUploader $fileUploader): Response
    {
        $event = new Event();
        $event->setSubmissionDate(new \DateTime());

        $form = $this->createForm(EventType::class, $event);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Fájl lekérése az űrlapról (mivel 'mapped' => false)
            $pictureFile = $form->get('pictureUrl')->getData();

            if ($pictureFile) {
                // A FileUploader service használata
                $pictureFileName = $fileUploader->upload($pictureFile);
                $event->setPictureUrl($pictureFileName);
            }

            $em->persist($event);
            $em->flush();

            return $this->redirectToRoute('event_dashboard');
        }

        return $this->render('event/create.html.twig', [
            'eventForm' => $form->createView(),
        ]);
    }

    // 3. DETAILS - Egy adott esemény részletes nézete (képpel és státusszal)
    #[Route('/event/details/{id}', name: 'event_details')]
    public function details(Event $event): Response
    {
        return $this->render('event/details.html.twig', [
            'event' => $event,
        ]);
    }

    // 4. EDIT - Meglévő esemény módosítása (kép frissítésével)
    #[Route('/event/edit/{id}', name: 'event_edit')]
    public function edit(Request $request, Event $event, EntityManagerInterface $em, FileUploader $fileUploader): Response
    {
        $form = $this->createForm(EventType::class, $event);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $pictureFile = $form->get('pictureUrl')->getData();

            if ($pictureFile) {
                $pictureFileName = $fileUploader->upload($pictureFile);
                $event->setPictureUrl($pictureFileName);
            }

            $em->flush();

            return $this->redirectToRoute('event_dashboard');
        }

        return $this->render('event/edit.html.twig', [
            'eventForm' => $form->createView(),
            'event' => $event
        ]);
    }

    // 5. DELETE - Esemény törlése
    #[Route('/event/delete/{id}', name: 'event_delete')]
    public function delete(Event $event, EntityManagerInterface $em): Response
    {
        $em->remove($event);
        $em->flush();

        return $this->redirectToRoute('event_dashboard');
    }
}