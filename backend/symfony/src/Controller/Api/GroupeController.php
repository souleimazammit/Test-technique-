<?php

namespace App\Controller\Api;

use App\Entity\Groupe;
use App\Repository\GroupeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/groupes', name: 'api_groupes_')]
class GroupeController extends AbstractController
{
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(GroupeRepository $repo): JsonResponse
    {
        $groupes = $repo->findAll();
        $data = [];

        foreach ($groupes as $groupe) {
            $data[] = [
                'id' => $groupe->getId(),
                'nom' => $groupe->getNom(),
                'origine' => $groupe->getOrigine(),
                'ville' => $groupe->getVille(),
                'anneeDebut' => $groupe->getAnneeDebut(),
                'anneeSeparation' => $groupe->getAnneeSeparation(),
                'fondateurs' => $groupe->getFondateurs(),
                'nombreMembres' => $groupe->getNombreMembres(),
                'courantMusical' => $groupe->getCourantMusical(),
            ];
        }

        return $this->json($data);
    }

    #[Route('', name: 'create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $groupe = new Groupe();
        $groupe->setNom($data['nom'] ?? '');
        $groupe->setOrigine($data['origine'] ?? '');
        $groupe->setVille($data['ville'] ?? '');
        $groupe->setAnneeDebut($data['anneeDebut'] ?? null);
        $groupe->setAnneeSeparation($data['anneeSeparation'] ?? null);
        $groupe->setFondateurs($data['fondateurs'] ?? null);
        $groupe->setNombreMembres($data['nombreMembres'] ?? null);
        $groupe->setCourantMusical($data['courantMusical'] ?? null);

        $em->persist($groupe);
        $em->flush();

        return $this->json(['status' => 'Groupe créé !', 'id' => $groupe->getId()]);
    }
}
