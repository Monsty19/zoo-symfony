<?php

namespace App\Service;

use App\Entity\Animal;
use App\Entity\Espece;
use App\Entity\Enclos;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class AnimalService
{
    protected EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    // -------------------
    // Convertit un Animal ou une liste d'Animals en tableau
    // -------------------
    private function animalToArray(Animal $animal): array
    {
        return [
            'id' => $animal->getId(),
            'nom' => $animal->getNom(),
            'genre' => $animal->getGenre(),
            'date_naissance' => $animal->getDateNaissance()?->format('Y-m-d'),
            'date_deces' => $animal->getDateDeces()?->format('Y-m-d'),
            'espece' => $animal->getEspece()?->getNom(),
            'enclos' => $animal->getEnclos()?->getNom(),
        ];
    }

    // -------------------
    // Crée un animal
    // -------------------
    public function createAnimal(array $data): array
    {
        $animal = new Animal();
        $this->fillAnimal($animal, $data);

        $this->entityManager->persist($animal);
        $this->entityManager->flush();

        return $this->animalToArray($animal);
    }

    // -------------------
    // Met à jour un animal
    // -------------------
    public function updateAnimal(int $id, array $data): array
    {
        $animal = $this->entityManager->getRepository(Animal::class)->find($id);
        if (!$animal) throw new NotFoundHttpException("Animal #$id non trouvé");

        $this->fillAnimal($animal, $data);
        $this->entityManager->flush();

        return $this->animalToArray($animal);
    }

    // -------------------
    // Supprime un animal
    // -------------------
    public function deleteAnimal(int $id): bool
    {
        $animal = $this->entityManager->getRepository(Animal::class)->find($id);
        if (!$animal) throw new NotFoundHttpException("Animal #$id non trouvé");

        $this->entityManager->remove($animal);
        $this->entityManager->flush();
        return true;
    }

    // -------------------
    // Récupère un animal
    // -------------------
    public function getAnimal(int $id): array
    {
        $animal = $this->entityManager->getRepository(Animal::class)->find($id);
        if (!$animal) throw new NotFoundHttpException("Animal #$id non trouvé");

        return $this->animalToArray($animal);
    }

    // -------------------
    // Récupère tous les animaux
    // -------------------
    public function getAnimals(): array
    {
        $animals = $this->entityManager->getRepository(Animal::class)->findAll();
        return array_map([$this, 'animalToArray'], $animals);
    }

    // -------------------
    // Remplit les champs d'un animal depuis un tableau de données
    // -------------------
    private function fillAnimal(Animal $animal, array $data): void
    {
        if (!empty($data['nom'])) $animal->setNom($data['nom']);
        if (!empty($data['date_naissance'])) $animal->setDateNaissance(new \DateTime($data['date_naissance']));
        if (array_key_exists('date_deces', $data)) $animal->setDateDeces($data['date_deces'] ? new \DateTime($data['date_deces']) : null);
        if (!empty($data['genre'])) $animal->setGenre($data['genre']);

        if (!empty($data['espece_id'])) {
            $espece = $this->entityManager->getRepository(Espece::class)->find($data['espece_id']);
            if (!$espece) throw new NotFoundHttpException("Espèce #{$data['espece_id']} non trouvée");
            $animal->setEspece($espece);
        }

        if (!empty($data['enclos_id'])) {
            $enclos = $this->entityManager->getRepository(Enclos::class)->find($data['enclos_id']);
            if (!$enclos) throw new NotFoundHttpException("Enclos #{$data['enclos_id']} non trouvé");
            $animal->setEnclos($enclos);
        }
    }
}