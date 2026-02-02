<?php

namespace App\Controller\Api;

use App\Entity\Concert;
use App\Entity\Salle;
use App\Entity\Groupe;
use App\Repository\SalleRepository;
use App\Repository\GroupeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/concerts')]
class ConcertController extends AbstractController
{
    #[Route('', methods: ['POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $em,
        SalleRepository $salleRepo,
        GroupeRepository $groupeRepo
    ): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['dateConcert'], $data['salleId'], $data['groupeIds'])) {
            return new JsonResponse(['error' => 'Données manquantes'], 400);
        }

        // Créer le concert
        $concert = new Concert();
        $concert->setDateConcert(new \DateTime($data['dateConcert']));

        // Récupérer la salle
        $salle = $salleRepo->find($data['salleId']);
        if (!$salle) {
            return new JsonResponse(['error' => 'Salle introuvable'], 404);
        }
        $concert->setSalle($salle);

        // Récupérer les groupes
        foreach ($data['groupeIds'] as $id) {
            $groupe = $groupeRepo->find($id);
            if ($groupe) {
                $concert->addGroupe($groupe);
            }
        }

        $em->persist($concert);
        $em->flush();

        return new JsonResponse([
            'success' => true,
            'id' => $concert->getId()
        ], 201);
    }
}
