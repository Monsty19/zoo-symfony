<?php

namespace App\Controller;

use App\Service\EnclosService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

final class EnclosController extends AbstractController
{
    #[Route('/api/enclos', name: 'createEnclos', methods: ['POST'])]

    public function createEnclos(Request $request, EnclosService $service): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $enclos = $service->createEnclos($data);
        return $this->json($enclos);
    }

    #[Route('/api/enclos/{id}', name: 'updateEnclos', methods: ['PATCH'])]

    public function updateEnclos(int $id, Request $request, EnclosService $service): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $enclos = $service->updateEnclos($id, $data);
        return $this->json($enclos);
    }

    #[Route('/api/enclos/{id}', name: 'deleteEnclos', methods: ['DELETE'])]

    public function deleteEnclos(int $id, EnclosService $service): JsonResponse
    {
        $service->deleteEnclos($id);
        return $this->json(['status' => 'deleted']);
    }

    #[Route('/api/enclos', name: 'getEnclosList', methods: ['GET'])]

    public function getEnclosList(EnclosService $service): JsonResponse
    {
        return $this->json($service->getEnclosList());
    }

    #[Route('/api/enclos/{id}', name: 'getEnclos', methods: ['GET'])]
    
    public function getEnclos(int $id, EnclosService $service): JsonResponse
    {
        return $this->json($service->getEnclos($id));
    }
}