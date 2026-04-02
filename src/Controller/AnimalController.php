<?php

namespace App\Controller;

use App\Service\AnimalService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

final class AnimalController extends AbstractController
{
    #[Route('/api/animal', name: 'createAnimal', methods: ['POST'])]
    public function createAnimal(Request $request, AnimalService $animalService): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $animal = $animalService->createAnimal($data);
        return $this->json($animal);
    }

    #[Route('/api/animal/{id}', name: 'updateAnimal', methods: ['PATCH'])]
    public function updateAnimal(int $id, Request $request, AnimalService $animalService): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $animal = $animalService->updateAnimal($id, $data);
        return $this->json($animal);
    }

    #[Route('/api/animal/{id}', name: 'deleteAnimal', methods: ['DELETE'])]
    public function deleteAnimal(int $id, AnimalService $animalService): JsonResponse
    {
        $animalService->deleteAnimal($id);
        return $this->json(['status' => 'deleted']);
    }

    #[Route('/api/animal', name: 'getAnimals', methods: ['GET'])]
    public function getAnimals(AnimalService $animalService): JsonResponse
    {
        $animals = $animalService->getAnimals();
        return $this->json($animals);
    }

    #[Route('/api/animal/{id}', name: 'getAnimal', methods: ['GET'])]
    public function getAnimal(int $id, AnimalService $animalService): JsonResponse
    {
        $animal = $animalService->getAnimal($id);
        return $this->json($animal);
    }
}