<?php

namespace App\Controller;

use App\Service\EspeceService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

final class EspeceController extends AbstractController
{
    #[Route('/api/espece', name: 'createEspece', methods: ['POST'])]
    public function createEspece(Request $request, EspeceService $service): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        return $this->json($service->createEspece($data));
    }

    #[Route('/api/espece/{id}', name: 'updateEspece', methods: ['PATCH'])]
    public function updateEspece(int $id, Request $request, EspeceService $service): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        return $this->json($service->updateEspece($id, $data));
    }

    #[Route('/api/espece/{id}', name: 'deleteEspece', methods: ['DELETE'])]
    public function deleteEspece(int $id, EspeceService $service): JsonResponse
    {
        $service->deleteEspece($id);
        return $this->json(['status' => 'deleted']);
    }

    #[Route('/api/espece', name: 'getEspeces', methods: ['GET'])]
    public function getEspeces(EspeceService $service): JsonResponse
    {
        return $this->json($service->getEspeces());
    }

    #[Route('/api/espece/{id}', name: 'getEspece', methods: ['GET'])]
    public function getEspece(int $id, EspeceService $service): JsonResponse
    {
        return $this->json($service->getEspece($id));
    }
}