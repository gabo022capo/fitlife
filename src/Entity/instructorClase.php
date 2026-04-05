<?php

namespace App\Entity;

use App\Repository\InstructorRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity(repositoryClass: InstructorRepository::class)]
#[ORM\Table(name: 'instructor')]
class Instructor
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 100)]
    private ?string $nombre = null;

    #[ORM\Column(type: 'string', length: 100)]
    private ?string $especialidad = null;

    // Relación con las clases que dicta
    #[ORM\OneToMany(mappedBy: 'instructor', targetEntity: Clase::class)]
    private Collection $clases;

    public function __construct()
    {
        $this->clases = new ArrayCollection();
    }

    // Getters y Setters...
    public function getId(): ?int { return $this->id; }
    public function getNombre(): ?string { return $this->nombre; }
    public function setNombre(string $nombre): self { $this->nombre = $nombre; return $this; }
}