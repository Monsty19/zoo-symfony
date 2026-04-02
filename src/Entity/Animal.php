<?php

namespace App\Entity;

use App\Repository\AnimalRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AnimalRepository::class)]
class Animal
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateNaissance = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $dateDeces = null;

    #[ORM\Column(length: 255)]
    private ?string $genre = null;

    #[ORM\ManyToOne(inversedBy: 'animals')]
    private ?Espece $espece = null;

    #[ORM\ManyToOne(inversedBy: 'animals')]
    private ?Enclos $enclos = null;

    /**
     * @var Collection<int, DateTransfert>
     */
    #[ORM\OneToMany(targetEntity: DateTransfert::class, mappedBy: 'animal')]
    private Collection $dateTransferts;

    public function __construct()
    {
        $this->dateTransferts = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getDateNaissance(): ?\DateTime
    {
        return $this->dateNaissance;
    }

    public function setDateNaissance(\DateTime $dateNaissance): static
    {
        $this->dateNaissance = $dateNaissance;

        return $this;
    }

    public function getDateDeces(): ?\DateTime
    {
        return $this->dateDeces;
    }

    public function setDateDeces(?\DateTime $dateDeces): static
    {
        $this->dateDeces = $dateDeces;

        return $this;
    }

    public function getGenre(): ?string
    {
        return $this->genre;
    }

    public function setGenre(string $genre): static
    {
        $this->genre = $genre;

        return $this;
    }

    public function getEspece(): ?Espece
    {
        return $this->espece;
    }

    public function setEspece(?Espece $espece): static
    {
        $this->espece = $espece;

        return $this;
    }

    public function getEnclos(): ?Enclos
    {
        return $this->enclos;
    }

    public function setEnclos(?Enclos $enclos): static
    {
        $this->enclos = $enclos;

        return $this;
    }

    /**
     * @return Collection<int, DateTransfert>
     */
    public function getDateTransferts(): Collection
    {
        return $this->dateTransferts;
    }

    public function addDateTransfert(DateTransfert $dateTransfert): static
    {
        if (!$this->dateTransferts->contains($dateTransfert)) {
            $this->dateTransferts->add($dateTransfert);
            $dateTransfert->setAnimal($this);
        }

        return $this;
    }

    public function removeDateTransfert(DateTransfert $dateTransfert): static
    {
        if ($this->dateTransferts->removeElement($dateTransfert)) {
            // set the owning side to null (unless already changed)
            if ($dateTransfert->getAnimal() === $this) {
                $dateTransfert->setAnimal(null);
            }
        }

        return $this;
    }
}
