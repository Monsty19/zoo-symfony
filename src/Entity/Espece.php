<?php

namespace App\Entity;

use App\Repository\EspeceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EspeceRepository::class)]
class Espece
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    /**
     * @var Collection<int, Animal>
     */
    #[ORM\OneToMany(targetEntity: Animal::class, mappedBy: 'espece')]
    private Collection $animals;

    /**
     * @var Collection<int, Enclos>
     */
    #[ORM\ManyToMany(targetEntity: Enclos::class, mappedBy: 'espece')]
    private Collection $enclos;

    /**
     * @var Collection<int, Soignant>
     */
    #[ORM\ManyToMany(targetEntity: Soignant::class, mappedBy: 'especes')]
    private Collection $soignants;

    /**
     * @var Collection<int, self>
     */
    #[ORM\ManyToMany(targetEntity: self::class, inversedBy: 'especes')]
    private Collection $cohabitations;

    /**
     * @var Collection<int, self>
     */
    #[ORM\ManyToMany(targetEntity: self::class, mappedBy: 'cohabitations')]
    private Collection $especes;

    public function __construct()
    {
        $this->animals = new ArrayCollection();
        $this->enclos = new ArrayCollection();
        $this->soignants = new ArrayCollection();
        $this->cohabitations = new ArrayCollection();
        $this->especes = new ArrayCollection();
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
            $animal->setEspece($this);
        }

        return $this;
    }

    public function removeAnimal(Animal $animal): static
    {
        if ($this->animals->removeElement($animal)) {
            // set the owning side to null (unless already changed)
            if ($animal->getEspece() === $this) {
                $animal->setEspece(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Enclos>
     */
    public function getEnclos(): Collection
    {
        return $this->enclos;
    }

    public function addEnclo(Enclos $enclo): static
    {
        if (!$this->enclos->contains($enclo)) {
            $this->enclos->add($enclo);
            $enclo->addEspece($this);
        }

        return $this;
    }

    public function removeEnclo(Enclos $enclo): static
    {
        if ($this->enclos->removeElement($enclo)) {
            $enclo->removeEspece($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, Soignant>
     */
    public function getSoignants(): Collection
    {
        return $this->soignants;
    }

    public function addSoignant(Soignant $soignant): static
    {
        if (!$this->soignants->contains($soignant)) {
            $this->soignants->add($soignant);
            $soignant->addEspece($this);
        }

        return $this;
    }

    public function removeSoignant(Soignant $soignant): static
    {
        if ($this->soignants->removeElement($soignant)) {
            $soignant->removeEspece($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, self>
     */
    public function getCohabitations(): Collection
    {
        return $this->cohabitations;
    }

    public function addCohabitation(self $cohabitation): static
    {
        if (!$this->cohabitations->contains($cohabitation)) {
            $this->cohabitations->add($cohabitation);
        }

        return $this;
    }

    public function removeCohabitation(self $cohabitation): static
    {
        $this->cohabitations->removeElement($cohabitation);

        return $this;
    }

    /**
     * @return Collection<int, self>
     */
    public function getEspeces(): Collection
    {
        return $this->especes;
    }

    public function addEspece(self $espece): static
    {
        if (!$this->especes->contains($espece)) {
            $this->especes->add($espece);
            $espece->addCohabitation($this);
        }

        return $this;
    }

    public function removeEspece(self $espece): static
    {
        if ($this->especes->removeElement($espece)) {
            $espece->removeCohabitation($this);
        }

        return $this;
    }
}
