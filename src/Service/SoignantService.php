<?php

namespace App\Service;

use App\Entity\Soignant;
use App\Entity\Espece;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class SoignantService
{
    protected EntityManagerInterface $entityManager;
    protected UserPasswordHasherInterface $passwordHasher;

    public function __construct(EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher)
    {
        $this->entityManager = $entityManager;
        $this->passwordHasher = $passwordHasher;
    }

    // Transforme un soignant en tableau
    private function soignantToArray(Soignant $soignant): array
    {
        // On récupère les espèces qu'il soigne
        $especes = $soignant->getEspeces()->map(fn($e) => $e->getNom())->toArray();

        return [
            'id' => $soignant->getId(),
            'matricule' => $soignant->getMatricule(),
            'prenom' => $soignant->getPrenom(),
            'tel' => $soignant->getTel(),
            'adresse' => $soignant->getAdresse(),
            'password' => $soignant->getPassword(),
            'especes' => $especes,
        ];
    }

    // Crée un soignant
    public function createSoignant(array $data): array
    {
        $soignant = new Soignant();
        $this->fillSoignant($soignant, $data);

        $this->entityManager->persist($soignant);
        $this->entityManager->flush();

        return $this->soignantToArray($soignant);
    }

    // Met à jour un soignant
    public function updateSoignant(int $id, array $data): array
    {
        $soignant = $this->entityManager->getRepository(Soignant::class)->find($id);
        if (!$soignant) throw new NotFoundHttpException("Soignant #$id non trouvé");

        $this->fillSoignant($soignant, $data);
        $this->entityManager->flush();

        return $this->soignantToArray($soignant);
    }

    // Supprime un soignant
    public function deleteSoignant(int $id): bool
    {
        $soignant = $this->entityManager->getRepository(Soignant::class)->find($id);
        if (!$soignant) throw new NotFoundHttpException("Soignant #$id non trouvé");

        $this->entityManager->remove($soignant);
        $this->entityManager->flush();
        return true;
    }

    // Récupère un soignant
    public function getSoignant(int $id): array
    {
        $soignant = $this->entityManager->getRepository(Soignant::class)->find($id);
        if (!$soignant) throw new NotFoundHttpException("Soignant #$id non trouvé");

        return $this->soignantToArray($soignant);
    }

    // Récupère tous les soignants
    public function getSoignants(): array
    {
        $soignants = $this->entityManager->getRepository(Soignant::class)->findAll();
        return array_map([$this, 'soignantToArray'], $soignants);
    }

    // Remplit les champs d'un soignant depuis un tableau
    private function fillSoignant(Soignant $soignant, array $data): void
    {
        if (!empty($data['matricule'])) $soignant->setMatricule($data['matricule']);
        if (!empty($data['prenom'])) $soignant->setPrenom($data['prenom']);
        if (!empty($data['tel'])) $soignant->setTel($data['tel']);
        if (!empty($data['adresse'])) $soignant->setAdresse($data['adresse']);
        if (!empty($data['password'])) $soignant->setPassword($data['password']);


        // Gestion des espèces associées
        if (!empty($data['especes_ids'])) {
            $soignant->getEspeces()->clear();
            foreach ($data['especes_ids'] as $id) {
                $espece = $this->entityManager->getRepository(Espece::class)->find($id);
                if (!$espece) throw new NotFoundHttpException("Espèce #$id non trouvée");
                $soignant->addEspece($espece);
            }
        }
    }
}