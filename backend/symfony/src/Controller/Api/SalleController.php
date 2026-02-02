<?php

namespace App\Controller\Api;

use App\Entity\Salle;
use App\Repository\SalleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/salles', name: 'api_salles_')]
class SalleController extends AbstractController
{
    // GET /api/salles
    #[Route('', name: 'list', methods: ['GET'])]
    public function index(SalleRepository $salleRepository): JsonResponse
    {
        $salles = $salleRepository->findAll();
        $data = [];

        foreach ($salles as $salle) {
            $data[] = [
                'id' => $salle->getId(),
                'nom' => $salle->getNom(),
                'ville' => $salle->getVille(),
                'capacite' => $salle->getCapacite()
            ];
        }

        return $this->json($data);
    }
    #[Route('', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $salle = new Salle();
        $salle->setNom($data['nom']);
        $salle->setVille($data['ville']);
        $salle->setCapacite($data['capacite']);

        $em->persist($salle);
        $em->flush();

        return $this->json([
            'status' => 'Salle created!',
            'id' => $salle->getId()
        ]);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(Salle $salle): JsonResponse
    {
        return $this->json([
            'id' => $salle->getId(),
            'nom' => $salle->getNom(),
            'ville' => $salle->getVille(),
            'capacite' => $salle->getCapacite()
        ]);
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function update(Request $request, Salle $salle, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $salle->setNom($data['nom'] ?? $salle->getNom());
        $salle->setVille($data['ville'] ?? $salle->getVille());
        $salle->setCapacite($data['capacite'] ?? $salle->getCapacite());

        $em->flush();

        return $this->json([
            'status' => 'Salle updated!',
            'id' => $salle->getId()
        ]);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(Salle $salle, EntityManagerInterface $em): JsonResponse
    {
        $em->remove($salle);
        $em->flush();

        return $this->json([
            'status' => 'Salle deleted!'
        ]);
    }
}