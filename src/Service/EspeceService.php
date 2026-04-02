<?php

namespace App\Service;

use App\Entity\Espece;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class EspeceService
{
    protected EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    private function especeToArray(Espece $espece): array
    {
        return [
            'id' => $espece->getId(),
            'nom' => $espece->getNom(),
        ];
    }

    public function createEspece(array $data): array
    {
        $espece = new Espece();
        if (!empty($data['nom'])) $espece->setNom($data['nom']);

        $this->entityManager->persist($espece);
        $this->entityManager->flush();

        return $this->especeToArray($espece);
    }

    public function updateEspece(int $id, array $data): array
    {
        $espece = $this->entityManager->getRepository(Espece::class)->find($id);
        if (!$espece) throw new NotFoundHttpException("Espèce #$id non trouvée");

        if (!empty($data['nom'])) $espece->setNom($data['nom']);

        $this->entityManager->flush();

        return $this->especeToArray($espece);
    }

    public function deleteEspece(int $id): bool
    {
        $espece = $this->entityManager->getRepository(Espece::class)->find($id);
        if (!$espece) throw new NotFoundHttpException("Espèce #$id non trouvée");

        $this->entityManager->remove($espece);
        $this->entityManager->flush();
        return true;
    }

    public function getEspece(int $id): array
    {
        $espece = $this->entityManager->getRepository(Espece::class)->find($id);
        if (!$espece) throw new NotFoundHttpException("Espèce #$id non trouvée");

        return $this->especeToArray($espece);
    }

    public function getEspeces(): array
    {
        $list = $this->entityManager->getRepository(Espece::class)->findAll();
        return array_map([$this, 'especeToArray'], $list);
    }
}