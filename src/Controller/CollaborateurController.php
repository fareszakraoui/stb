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
use Symfony\Component\Validator\Validator\ValidatorInterface;

use Knp\Component\Pager\PaginatorInterface;

#[Route('/collaborateurs', name: 'app_collaborateur_')]
class CollaborateurController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(
        Request $request,
        CollaborateurRepository $repository,
        PoleRepository $poleRepo,
        PaginatorInterface $paginator
    ): Response {
        $search = $request->query->get('search', '');
        $statut = $request->query->get('statut', '');
        $poleId = $request->query->get('pole', '');
        $page = $request->query->getInt('page', 1);

        if ($search || $statut || $poleId) {
            $queryOrData = $repository->search($search, $statut ?: null, $poleId ?: null);
        } else {
            $queryOrData = $repository->findBy([], ['id' => 'DESC']);
        }

        $collaborateurs = $paginator->paginate(
            $queryOrData,
            $page,
            5 /* Max 5 par page */
        );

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

    #[Route('/ajout-multiple', name: 'batch_new', methods: ['GET', 'POST'])]
    public function batchNew(
        Request $request,
        EntityManagerInterface $em,
        PoleRepository $poleRepo,
        CollaborateurRepository $collabRepo,
        ValidatorInterface $validator
    ): Response {
        $poles = $poleRepo->findAll();
        $errors = [];
        $submittedData = [];

        if ($request->isMethod('POST')) {
            $rows = $request->request->all('collaborateurs');
            if (empty($rows)) {
                $this->addFlash('danger', 'Veuillez saisir au moins un collaborateur.');
                return $this->render('collaborateur/batch_new.html.twig', [
                    'poles' => $poles,
                    'submittedData' => [],
                ]);
            }

            $entitiesToSave = [];
            $seenMatricules = [];

            foreach ($rows as $index => $row) {
                $lineNum = $index + 1;
                $matricule = trim($row['matricule'] ?? '');
                $nom = trim($row['nom'] ?? '');
                $prenom = trim($row['prenom'] ?? '');
                $telephone = trim($row['telephone'] ?? '');
                $adresse = trim($row['adresse'] ?? '');
                $poste = trim($row['poste'] ?? '');
                $statut = trim($row['statut'] ?? 'Actif');
                $poleId = trim($row['pole'] ?? '');
                $dateRecrutementStr = trim($row['dateRecrutement'] ?? '');

                $submittedData[] = [
                    'matricule' => $matricule,
                    'nom' => $nom,
                    'prenom' => $prenom,
                    'telephone' => $telephone,
                    'adresse' => $adresse,
                    'poste' => $poste,
                    'statut' => $statut,
                    'pole' => $poleId,
                    'dateRecrutement' => $dateRecrutementStr,
                ];

                $collab = new Collaborateur();
                $collab->setMatricule($matricule);
                $collab->setNom($nom);
                $collab->setPrenom($prenom);
                $collab->setTelephone($telephone !== '' ? $telephone : null);
                $collab->setAdresse($adresse !== '' ? $adresse : null);
                $collab->setPoste($poste !== '' ? $poste : null);
                $collab->setStatut($statut !== '' ? $statut : 'Actif');

                if ($poleId !== '') {
                    $poleObj = $poleRepo->find((int) $poleId);
                    if ($poleObj) {
                        $collab->setPole($poleObj);
                    }
                }

                if ($dateRecrutementStr !== '') {
                    try {
                        $dt = new \DateTime($dateRecrutementStr);
                        $collab->setDateRecrutement($dt);
                    } catch (\Exception $e) {
                        $errors[] = sprintf("Ligne #%d: Format de date de recrutement invalide.", $lineNum);
                    }
                }

                // Check duplicate matricule within the same batch
                if ($matricule !== '') {
                    if (in_array(mb_strtolower($matricule), $seenMatricules, true)) {
                        $errors[] = sprintf("Ligne #%d: Le matricule '%s' est en double dans ce lot.", $lineNum, $matricule);
                    } else {
                        $seenMatricules[] = mb_strtolower($matricule);
                    }

                    // Check duplicate matricule in DB
                    $existing = $collabRepo->findOneBy(['matricule' => $matricule]);
                    if ($existing) {
                        $errors[] = sprintf("Ligne #%d: Le matricule '%s' existe déjà en base de données.", $lineNum, $matricule);
                    }
                }

                // Symfony Validator checks
                $violations = $validator->validate($collab);
                if (count($violations) > 0) {
                    foreach ($violations as $violation) {
                        $errors[] = sprintf("Ligne #%d (%s %s): %s", $lineNum, $prenom, $nom, $violation->getMessage());
                    }
                }

                $entitiesToSave[] = $collab;
            }

            if (empty($errors)) {
                foreach ($entitiesToSave as $entity) {
                    $em->persist($entity);
                }
                $em->flush();

                $count = count($entitiesToSave);
                $this->addFlash('success', sprintf('%d collaborateur(s) ont été ajoutés simultanément avec succès !', $count));
                return $this->redirectToRoute('app_collaborateur_index');
            } else {
                foreach ($errors as $err) {
                    $this->addFlash('danger', $err);
                }
            }
        }

        return $this->render('collaborateur/batch_new.html.twig', [
            'poles' => $poles,
            'submittedData' => $submittedData,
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
