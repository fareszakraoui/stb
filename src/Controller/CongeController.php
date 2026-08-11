<?php

namespace App\Controller;

use App\Entity\Conge;
use App\Form\CongeType;
use App\Repository\CollaborateurRepository;
use App\Repository\CongeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/conges', name: 'app_conge_')]
class CongeController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(CongeRepository $repository): Response
    {
        $conges = $repository->findBy([], ['dateDebut' => 'DESC']);
        $total = count($conges);
        $pageSize = 10;
        $currentPage = 1;
        $totalPages = max(1, (int) ceil($total / $pageSize));

        return $this->render('conge/index.html.twig', [
            'conges' => $conges,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'pageSize' => $pageSize,
        ]);
    }

    #[Route('/nouveau', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, CollaborateurRepository $collabRepo): Response
    {
        $conge = new Conge();
        $form = $this->createForm(CongeType::class, $conge);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($conge);
            $em->flush();
            $this->addFlash('success', 'Demande de congé enregistrée !');
            return $this->redirectToRoute('app_conge_index');
        }
        return $this->render('conge/new.html.twig', ['form' => $form->createView()]);
    }

    #[Route('/{id}/modifier', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Conge $conge, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(CongeType::class, $conge);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Congé modifié avec succès !');
            return $this->redirectToRoute('app_conge_index');
        }
        return $this->render('conge/edit.html.twig', ['form' => $form->createView(), 'conge' => $conge]);
    }

    #[Route('/{id}/statut/{statut}', name: 'update_statut', methods: ['POST'])]
    public function updateStatut(
        Request $request,
        Conge $conge,
        string $statut,
        EntityManagerInterface $em,
        MailerInterface $mailer
    ): Response {
        if ($this->isCsrfTokenValid('statut' . $conge->getId(), $request->request->get('_token'))) {
            $conge->setStatut($statut);
            $em->flush();
            $this->addFlash('success', 'Statut du congé mis à jour.');

            // Send email notification to collaborator
            $collaborateur = $conge->getCollaborateur();
            if ($collaborateur && $collaborateur->getEmail()) {
                try {
                    $htmlBody = $this->renderView('emails/conge_notification.html.twig', [
                        'conge' => $conge,
                        'collaborateur' => $collaborateur,
                    ]);

                    $fromEmail = $_ENV['MAILER_FROM_EMAIL'] ?? 'amaltr21@gmail.com';
                    $fromName = $_ENV['MAILER_FROM_NAME'] ?? 'STB Bank RH';

                    $statutLabel = $statut === 'Approuvé' ? 'Approuvé' : 'Refusé';
                    $email = (new Email())
                        ->from("$fromName <$fromEmail>")
                        ->to($collaborateur->getEmail())
                        ->replyTo($fromEmail)
                        ->subject("STB Bank RH — Congé $statutLabel | " . $conge->getDateDebut()->format('d/m/Y') . " - " . $conge->getDateFin()->format('d/m/Y'))
                        ->html($htmlBody);

                    $mailer->send($email);
                    $this->addFlash('success', 'Notification email envoyée avec succès à ' . $collaborateur->getEmail());
                } catch (\Exception $e) {
                    $this->addFlash('danger', 'Email non envoyé : ' . $e->getMessage());
                }
            }
        }
        return $this->redirectToRoute('app_conge_index');
    }

    #[Route('/{id}/supprimer', name: 'delete', methods: ['POST'])]
    public function delete(Request $request, Conge $conge, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $conge->getId(), $request->request->get('_token'))) {
            $em->remove($conge);
            $em->flush();
            $this->addFlash('success', 'Congé supprimé.');
        }
        return $this->redirectToRoute('app_conge_index');
    }
}
