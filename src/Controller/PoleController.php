<?php

namespace App\Controller;

use App\Entity\Pole;
use App\Form\PoleType;
use App\Repository\PoleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

use Knp\Component\Pager\PaginatorInterface;

#[Route('/poles', name: 'app_pole_')]
class PoleController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(Request $request, PoleRepository $repository, PaginatorInterface $paginator): Response
    {
        $poles = $paginator->paginate(
            $repository->findBy([], ['id' => 'DESC']),
            $request->query->getInt('page', 1),
            6 /* Max 6 par page pour les poles */
        );

        return $this->render('pole/index.html.twig', [
            'poles' => $poles,
        ]);
    }

    #[Route('/nouveau', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $pole = new Pole();
        $form = $this->createForm(PoleType::class, $pole);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($pole);
            $em->flush();
            $this->addFlash('success', 'Pôle créé avec succès !');
            return $this->redirectToRoute('app_pole_index');
        }
        return $this->render('pole/new.html.twig', ['form' => $form->createView()]);
    }

    #[Route('/{id}/modifier', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Pole $pole, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(PoleType::class, $pole);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Pôle modifié avec succès !');
            return $this->redirectToRoute('app_pole_index');
        }
        return $this->render('pole/edit.html.twig', ['form' => $form->createView(), 'pole' => $pole]);
    }

    #[Route('/{id}/supprimer', name: 'delete', methods: ['POST'])]
    public function delete(Request $request, Pole $pole, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $pole->getId(), $request->request->get('_token'))) {
            foreach ($pole->getCollaborateurs() as $collab) {
                $collab->setPole(null);
            }
            $em->remove($pole);
            $em->flush();
            $this->addFlash('success', 'Pôle supprimé.');
        }
        return $this->redirectToRoute('app_pole_index');
    }
}
