<?php

namespace App\Entity;

use App\Repository\CabinetNewsUserShowRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CabinetNewsUserShowRepository::class)]
class CabinetNewsUserShow
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    private ?User $user = null;

    #[ORM\Column]
    private ?int $last_new = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getLastNew(): ?int
    {
        return $this->last_new;
    }

    public function setLastNew(int $last_new): static
    {
        $this->last_new = $last_new;

        return $this;
    }
}
