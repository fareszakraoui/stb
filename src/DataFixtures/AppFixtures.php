<?php

namespace App\DataFixtures;

use App\Entity\Collaborateur;
use App\Entity\Conge;
use App\Entity\Pole;
use App\Entity\Utilisateur;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        // === UTILISATEURS ===
        $admin = new Utilisateur();
        $admin->setEmail('admin@stb.com.tn');
        $admin->setRole('ROLE_ADMIN');
        $admin->setPassword($this->hasher->hashPassword($admin, 'admin123'));
        $manager->persist($admin);

        $rh = new Utilisateur();
        $rh->setEmail('rh@stb.com.tn');
        $rh->setRole('ROLE_RH');
        $rh->setPassword($this->hasher->hashPassword($rh, 'rh123'));
        $manager->persist($rh);

        // === POLES ===
        $polesData = [
            ['Direction Générale', 'Direction et stratégie de la banque'],
            ['Direction des Crédits', 'Gestion des crédits et financement'],
            ['Direction Informatique', 'Systèmes dinformation et infrastructure'],
            ['Direction Commerciale', 'Développement commercial et clientèle'],
            ['Direction des Ressources Humaines', 'Gestion du personnel et recrutement'],
            ['Direction Financière', 'Comptabilité et gestion financière'],
        ];

        $poles = [];
        foreach ($polesData as [$nom, $desc]) {
            $pole = new Pole();
            $pole->setNom($nom);
            $pole->setDescription($desc);
            $manager->persist($pole);
            $poles[] = $pole;
        }

        // === COLLABORATEURS ===
        $collabsData = [
            ['STB-001', 'Ben Ali', 'Mohamed', '22 100 001', 'Tunis, Rue de la Liberté', 'Directeur Général', 'Actif', 0],
            ['STB-002', 'Gharbi', 'Fatma', '22 100 002', 'Ariana, Cité Ennasr', 'Responsable RH', 'Actif', 4],
            ['STB-003', 'Maalej', 'Khaled', '22 100 003', 'Sfax, Route Mahdia', 'Chef Développeur', 'Actif', 2],
            ['STB-004', 'Trabelsi', 'Amira', '22 100 004', 'Tunis, Lac 1', 'Analyste Crédit', 'Actif', 1],
            ['STB-005', 'Hamdi', 'Sami', '22 100 005', 'Sousse, Corniche', 'Conseiller Clientèle', 'Actif', 3],
            ['STB-006', 'Jebali', 'Nadia', '22 100 006', 'Tunis, El Menzah', 'Comptable', 'Actif', 5],
            ['STB-007', 'Boughanmi', 'Tarek', '22 100 007', 'La Marsa, Tunis', 'Ingénieur Système', 'Actif', 2],
            ['STB-008', 'Chaabane', 'Ines', '22 100 008', 'Monastir, Centre', 'Chargée de Communication', 'Inactif', 3],
            ['STB-009', 'Oueslati', 'Riadh', '22 100 009', 'Bizerte, Zarzouna', 'Juriste', 'Actif', 1],
            ['STB-010', 'Lakhal', 'Mouna', '22 100 010', 'Tunis, Belvédère', 'Analyste Financier', 'Archivé', 5],
        ];

        $collaborateurs = [];
        foreach ($collabsData as $idx => [$mat, $nom, $prenom, $tel, $adr, $poste, $statut, $poleIdx]) {
            $c = new Collaborateur();
            $c->setMatricule($mat);
            $c->setNom($nom);
            $c->setPrenom($prenom);
            $c->setTelephone($tel);
            $c->setAdresse($adr);
            $c->setPoste($poste);
            $c->setStatut($statut);
            $c->setPole($poles[$poleIdx]);
            $c->setDateRecrutement(new \DateTime('-' . ($idx + 1) . ' years'));
            $manager->persist($c);
            $collaborateurs[] = $c;
        }

        // === CONGES ===
        $congesData = [
            [0, '2025-06-01', '2025-06-15', 'Congé annuel', 'Approuvé', 'Vacances estivales'],
            [1, '2025-07-01', '2025-07-05', 'Congé maladie', 'Approuvé', 'Maladie'],
            [2, '2025-07-15', '2025-07-20', 'Congé annuel', 'En attente', null],
            [3, '2025-08-01', '2025-08-10', 'Congé exceptionnel', 'En attente', 'Mariage'],
            [4, '2025-05-20', '2025-05-25', 'Congé sans solde', 'Refusé', 'Raisons personnelles'],
        ];

        foreach ($congesData as [$collabIdx, $debut, $fin, $type, $statut, $motif]) {
            $conge = new Conge();
            $conge->setCollaborateur($collaborateurs[$collabIdx]);
            $conge->setDateDebut(new \DateTime($debut));
            $conge->setDateFin(new \DateTime($fin));
            $conge->setType($type);
            $conge->setStatut($statut);
            $conge->setMotif($motif);
            $manager->persist($conge);
        }

        $manager->flush();
    }
}
