<?php

namespace App\Entity;

use App\Repository\CabinetNewsItemRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CabinetNewsItemRepository::class)]
class CabinetNewsItem
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $added = null;

    #[ORM\Column(length: 255)]
    private ?string $title_ru = null;

    #[ORM\Column(length: 255)]
    private ?string $text_ru = null;

    #[ORM\Column(length: 255)]
    private ?string $text_en = null;

    #[ORM\Column(length: 255)]
    private ?string $title_en = null;

    #[ORM\Column(length: 255)]
    private ?string $image = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAdded(): ?\DateTimeInterface
    {
        return $this->added;
    }

    public function setAdded(\DateTimeInterface $added): static
    {
        $this->added = $added;

        return $this;
    }

    public function getTitleRu(): ?string
    {
        return $this->title_ru;
    }

    public function setTitleRu(string $title_ru): static
    {
        $this->title_ru = $title_ru;

        return $this;
    }

    public function getTextRu(): ?string
    {
        return $this->text_ru;
    }

    public function setTextRu(string $text_ru): static
    {
        $this->text_ru = $text_ru;

        return $this;
    }

    public function getTextEn(): ?string
    {
        return $this->text_en;
    }

    public function setTextEn(string $text_en): static
    {
        $this->text_en = $text_en;

        return $this;
    }

    public function getTitleEn(): ?string
    {
        return $this->title_en;
    }

    public function setTitleEn(string $title_en): static
    {
        $this->title_en = $title_en;

        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(string $image): static
    {
        $this->image = $image;

        return $this;
    }
}
