<?php

namespace App\Service;

use App\Entity\Enclos;
use App\Entity\Espece;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class EnclosService
{
    protected EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    private function enclosToArray(Enclos $enclos): array
    {
        $especes = $enclos->getEspece()->map(fn($e) => $e->getNom())->toArray();

        return [
            'id' => $enclos->getId(),
            'nom' => $enclos->getNom(),
            'superficie' => $enclos->getSuperficie(),
            'especes' => $especes,
        ];
    }

    public function createEnclos(array $data): array
    {
        $enclos = new Enclos();
        $this->fillEnclos($enclos, $data);

        $this->entityManager->persist($enclos);
        $this->entityManager->flush();

        return $this->enclosToArray($enclos);
    }

    public function updateEnclos(int $id, array $data): array
    {
        $enclos = $this->entityManager->getRepository(Enclos::class)->find($id);
        if (!$enclos) throw new NotFoundHttpException("Enclos #$id non trouvé");

        $this->fillEnclos($enclos, $data);
        $this->entityManager->flush();

        return $this->enclosToArray($enclos);
    }

    public function deleteEnclos(int $id): bool
    {
        $enclos = $this->entityManager->getRepository(Enclos::class)->find($id);
        if (!$enclos) throw new NotFoundHttpException("Enclos #$id non trouvé");

        $this->entityManager->remove($enclos);
        $this->entityManager->flush();
        return true;
    }

    public function getEnclos(int $id): array
    {
        $enclos = $this->entityManager->getRepository(Enclos::class)->find($id);
        if (!$enclos) throw new NotFoundHttpException("Enclos #$id non trouvé");

        return $this->enclosToArray($enclos);
    }

    public function getEnclosList(): array
    {
        $enclos = $this->entityManager->getRepository(Enclos::class)->findAll();
        return array_map([$this, 'enclosToArray'], $enclos);
    }

    private function fillEnclos(Enclos $enclos, array $data): void
    {
        if (!empty($data['nom'])) $enclos->setNom($data['nom']);
        if (!empty($data['superficie'])) $enclos->setSuperficie($data['superficie']);

        if (!empty($data['especes_ids'])) {
            $enclos->getEspece()->clear();
            foreach ($data['especes_ids'] as $id) {
                $espece = $this->entityManager->getRepository(Espece::class)->find($id);
                if (!$espece) throw new NotFoundHttpException("Espèce #$id non trouvée");
                $enclos->addEspece($espece);
            }
        }
    }
}