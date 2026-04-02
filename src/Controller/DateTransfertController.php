<?php

namespace App\Controller;

use App\Service\DateTransfertService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

final class DateTransfertController extends AbstractController
{
    #[Route('/api/transfert', name: 'createTransfer', methods: ['POST'])]
    public function createTransfer(Request $request, DateTransfertService $service): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $transfer = $service->createTransfer($data);
        return $this->json($transfer);
    }

    #[Route('/api/transfert', name: 'getTransfers', methods: ['GET'])]
    public function getTransfers(DateTransfertService $service): JsonResponse
    {
        return $this->json($service->getTransfers());
    }

    #[Route('/api/transfert/{id}', name: 'getTransfer', methods: ['GET'])]
    public function getTransfer(int $id, DateTransfertService $service): JsonResponse
    {
        return $this->json($service->getTransfer($id));
    }
}