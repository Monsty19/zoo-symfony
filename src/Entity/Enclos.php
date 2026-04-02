<?php

namespace App\Entity;

use App\Repository\EnclosRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EnclosRepository::class)]
class Enclos
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column]
    private ?float $superficie = null;

    /**
     * @var Collection<int, Animal>
     */
    #[ORM\OneToMany(targetEntity: Animal::class, mappedBy: 'enclos')]
    private Collection $animals;

    /**
     * @var Collection<int, Espece>
     */
    #[ORM\ManyToMany(targetEntity: Espece::class, inversedBy: 'enclos')]
    private Collection $espece;

    /**
     * @var Collection<int, DateTransfert>
     */
    #[ORM\OneToMany(targetEntity: DateTransfert::class, mappedBy: 'enclos')]
    private Collection $dateTransferts;

    public function __construct()
    {
        $this->animals = new ArrayCollection();
        $this->espece = new ArrayCollection();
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

    public function getSuperficie(): ?float
    {
        return $this->superficie;
    }

    public function setSuperficie(float $superficie): static
    {
        $this->superficie = $superficie;

        return $this;
    }

    /**
     * @return Collection<int, Animal>
     */
    public function getAnimals(): Collection
    {
        return $this->animals;
    }

    public function addAnimal(Animal $animal): static
    {
        if (!$this->animals->contains($animal)) {
            $this->animals->add($animal);
            $animal->setEnclos($this);
        }

        return $this;
    }

    public function removeAnimal(Animal $animal): static
    {
        if ($this->animals->removeElement($animal)) {
            // set the owning side to null (unless already changed)
            if ($animal->getEnclos() === $this) {
                $animal->setEnclos(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Espece>
     */
    public function getEspece(): Collection
    {
        return $this->espece;
    }

    public function addEspece(Espece $espece): static
    {
        if (!$this->espece->contains($espece)) {
            $this->espece->add($espece);
        }

        return $this;
    }

    public function removeEspece(Espece $espece): static
    {
        $this->espece->removeElement($espece);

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
            $dateTransfert->setEnclos($this);
        }

        return $this;
    }

    public function removeDateTransfert(DateTransfert $dateTransfert): static
    {
        if ($this->dateTransferts->removeElement($dateTransfert)) {
            // set the owning side to null (unless already changed)
            if ($dateTransfert->getEnclos() === $this) {
                $dateTransfert->setEnclos(null);
            }
        }

        return $this;
    }
}
