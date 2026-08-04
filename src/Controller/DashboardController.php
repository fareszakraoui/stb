<?php

namespace App\Controller;

use App\Repository\CollaborateurRepository;
use App\Repository\CongeRepository;
use App\Repository\PoleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/', name: 'app_')]
class DashboardController extends AbstractController
{
    #[Route('dashboard', name: 'dashboard')]
    public function index(
        CollaborateurRepository $collaborateurRepo,
        PoleRepository $poleRepo,
        CongeRepository $congeRepo
    ): Response {
        $totalCollaborateurs = $collaborateurRepo->count([]);
        $totalPoles = $poleRepo->count([]);
        $totalConges = $congeRepo->count([]);
        $congesEnAttente = $congeRepo->count(['statut' => 'En attente']);

        $statsByStatut = $collaborateurRepo->countByStatut();
        $statsByPole = $collaborateurRepo->countByPole();
        $congesByStatut = $congeRepo->countByStatut();

        $recentCollaborateurs = $collaborateurRepo->findBy([], ['id' => 'DESC'], 5);

        return $this->render('dashboard/index.html.twig', [
            'totalCollaborateurs' => $totalCollaborateurs,
            'totalPoles' => $totalPoles,
            'totalConges' => $totalConges,
            'congesEnAttente' => $congesEnAttente,
            'statsByStatut' => $statsByStatut,
            'statsByPole' => $statsByPole,
            'congesByStatut' => $congesByStatut,
            'recentCollaborateurs' => $recentCollaborateurs,
        ]);
    }

    #[Route('', name: 'home')]
    public function home(): Response
    {
        return $this->redirectToRoute('app_dashboard');
    }
}
