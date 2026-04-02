<?php

namespace App\Controller;

use App\Service\SoignantService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

final class SoignantController extends AbstractController
{
    #[Route('/api/soignant', name: 'createSoignant', methods: ['POST'])]
    public function createSoignant(Request $request, SoignantService $soignantService): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $soignant = $soignantService->createSoignant($data);
        return $this->json($soignant);
    }

    #[Route('/api/soignant/{id}', name: 'updateSoignant', methods: ['PATCH'])]
    public function updateSoignant(int $id, Request $request, SoignantService $soignantService): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $soignant = $soignantService->updateSoignant($id, $data);
        return $this->json($soignant);
    }

    #[Route('/api/soignant/{id}', name: 'deleteSoignant', methods: ['DELETE'])]
    public function deleteSoignant(int $id, SoignantService $soignantService): JsonResponse
    {
        $soignantService->deleteSoignant($id);
        return $this->json(['status' => 'deleted']);
    }

    #[Route('/api/soignant', name: 'getSoignants', methods: ['GET'])]
    public function getSoignants(SoignantService $soignantService): JsonResponse
    {
        $soignants = $soignantService->getSoignants();
        return $this->json($soignants);
    }

    #[Route('/api/soignant/{id}', name: 'getSoignant', methods: ['GET'])]
    public function getSoignant(int $id, SoignantService $soignantService): JsonResponse
    {
        $soignant = $soignantService->getSoignant($id);
        return $this->json($soignant);
    }
}