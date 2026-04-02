<?php

namespace App\Service;

use App\Entity\DateTransfert;
use App\Entity\Animal;
use App\Entity\Enclos;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class DateTransfertService
{
    protected EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    // Transforme un transfert en tableau
    private function dateTransfertToArray(DateTransfert $dt): array
    {
        return [
            'id' => $dt->getId(),
            'date' => $dt->getDate()?->format('Y-m-d H:i:s'),
            'animal' => $dt->getAnimal()?->getNom(),
            'enclos' => $dt->getEnclos()?->getNom(),
        ];
    }

    // Crée un transfert et met à jour l'enclos de l'animal
    public function createTransfer(array $data): array
    {
        $animal = $this->entityManager->getRepository(Animal::class)->find($data['animal_id'] ?? null);
        if (!$animal) throw new NotFoundHttpException("Animal non trouvé");

        $enclos = $this->entityManager->getRepository(Enclos::class)->find($data['enclos_id'] ?? null);
        if (!$enclos) throw new NotFoundHttpException("Enclos non trouvé");

        $dt = new DateTransfert();
        $dt->setAnimal($animal);
        $dt->setEnclos($enclos);
        $dt->setDate(!empty($data['date']) ? new \DateTime($data['date']) : new \DateTime());

        // Met à jour l'enclos actuel de l'animal
        $animal->setEnclos($enclos);

        $this->entityManager->persist($dt);
        $this->entityManager->flush();

        return $this->dateTransfertToArray($dt);
    }

    public function getTransfers(): array
    {
        $list = $this->entityManager->getRepository(DateTransfert::class)->findAll();
        return array_map([$this, 'dateTransfertToArray'], $list);
    }

    public function getTransfer(int $id): array
    {
        $dt = $this->entityManager->getRepository(DateTransfert::class)->find($id);
        if (!$dt) throw new NotFoundHttpException("Transfert non trouvé");
        return $this->dateTransfertToArray($dt);
    }
}