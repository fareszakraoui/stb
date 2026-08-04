<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/utilisateurs', name: 'app_utilisateur_')]
class UtilisateurController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(UtilisateurRepository $repository): Response
    {
        return $this->render('utilisateur/index.html.twig', [
            'utilisateurs' => $repository->findAll(),
        ]);
    }

    #[Route('/nouveau', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        if ($request->isMethod('POST')) {
            $utilisateur = new Utilisateur();
            $utilisateur->setEmail($request->request->get('email'));
            $utilisateur->setRole($request->request->get('role', 'ROLE_RH'));
            $hashed = $hasher->hashPassword($utilisateur, $request->request->get('password'));
            $utilisateur->setPassword($hashed);
            $em->persist($utilisateur);
            $em->flush();
            $this->addFlash('success', 'Utilisateur créé avec succès !');
            return $this->redirectToRoute('app_utilisateur_index');
        }
        return $this->render('utilisateur/new.html.twig');
    }

    #[Route('/{id}/supprimer', name: 'delete', methods: ['POST'])]
    public function delete(Request $request, Utilisateur $utilisateur, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $utilisateur->getId(), $request->request->get('_token'))) {
            $em->remove($utilisateur);
            $em->flush();
            $this->addFlash('success', 'Utilisateur supprimé.');
        }
        return $this->redirectToRoute('app_utilisateur_index');
    }
}
