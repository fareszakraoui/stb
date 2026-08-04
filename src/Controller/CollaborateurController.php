<?php

namespace App\Controller;

use App\Entity\Collaborateur;
use App\Form\CollaborateurType;
use App\Repository\CollaborateurRepository;
use App\Repository\PoleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/collaborateurs', name: 'app_collaborateur_')]
class CollaborateurController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(
        Request $request,
        CollaborateurRepository $repository,
        PoleRepository $poleRepo
    ): Response {
        $search = $request->query->get('search', '');
        $statut = $request->query->get('statut', '');
        $poleId = $request->query->get('pole', '');

        if ($search || $statut || $poleId) {
            $collaborateurs = $repository->search($search, $statut ?: null, $poleId ?: null);
        } else {
            $collaborateurs = $repository->findAll();
        }

        return $this->render('collaborateur/index.html.twig', [
            'collaborateurs' => $collaborateurs,
            'poles' => $poleRepo->findAll(),
            'search' => $search,
            'statut' => $statut,
            'poleId' => $poleId,
        ]);
    }

    #[Route('/nouveau', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $collaborateur = new Collaborateur();
        $form = $this->createForm(CollaborateurType::class, $collaborateur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($collaborateur);
            $em->flush();
            $this->addFlash('success', 'Collaborateur ajouté avec succès !');
            return $this->redirectToRoute('app_collaborateur_index');
        }

        return $this->render('collaborateur/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(Collaborateur $collaborateur): Response
    {
        return $this->render('collaborateur/show.html.twig', [
            'collaborateur' => $collaborateur,
        ]);
    }

    #[Route('/{id}/modifier', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Collaborateur $collaborateur, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(CollaborateurType::class, $collaborateur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Collaborateur modifié avec succès !');
            return $this->redirectToRoute('app_collaborateur_index');
        }

        return $this->render('collaborateur/edit.html.twig', [
            'form' => $form->createView(),
            'collaborateur' => $collaborateur,
        ]);
    }

    #[Route('/{id}/archiver', name: 'archive', methods: ['POST'])]
    public function archive(Request $request, Collaborateur $collaborateur, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('archive' . $collaborateur->getId(), $request->request->get('_token'))) {
            $collaborateur->setStatut('Archivé');
            $em->flush();
            $this->addFlash('success', 'Collaborateur archivé.');
        }
        return $this->redirectToRoute('app_collaborateur_index');
    }

    #[Route('/{id}/supprimer', name: 'delete', methods: ['POST'])]
    public function delete(Request $request, Collaborateur $collaborateur, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $collaborateur->getId(), $request->request->get('_token'))) {
            foreach ($collaborateur->getConges() as $conge) {
                $em->remove($conge);
            }
            if ($collaborateur->getUtilisateur()) {
                $collaborateur->getUtilisateur()->setCollaborateur(null);
            }
            $em->remove($collaborateur);
            $em->flush();
            $this->addFlash('success', 'Collaborateur supprimé.');
        }
        return $this->redirectToRoute('app_collaborateur_index');
    }
}
