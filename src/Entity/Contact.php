<?php

namespace App\Entity;

use App\Repository\ContactRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ContactRepository::class)]
class Contact
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Assert\NotBlank(message: "L'email est obligatoire.")]
    #[Assert\Email(message: "L'adresse email n'est pas valide.")]
    #[Assert\Length(max: 254, maxMessage: "L'email ne doit pas dépasser 254 caractères.")]
    #[ORM\Column(length: 255)]
    private ?string $email = null;

    #[Assert\NotBlank(message: "L'objet est obligatoire.")]
    #[Assert\Length(
        min: 10,
        max: 50,
        minMessage: "L'objet doit contenir au moins 10 caractères.",
        maxMessage: "L'objet ne doit pas dépasser 50 caractères."
    )]
    #[ORM\Column(length: 50)]
    private ?string $object = null;

    #[Assert\NotBlank(message: "Le contenu est obligatoire.")]
    #[Assert\Length(
        min: 10,
        max: 5000,
        minMessage: "Le contenu doit contenir au moins 10 caractères.",
        maxMessage: "Le contenu ne doit pas dépasser 5000 caractères."
    )]
    #[ORM\Column(type: Types::TEXT)]
    private ?string $content = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $dateOfCreation = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $dateOfUpdate = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;
        return $this;
    }

    public function getObject(): ?string
    {
        return $this->object;
    }

    public function setObject(string $object): static
    {
        $this->object = $object;
        return $this;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(string $content): static
    {
        $this->content = $content;
        return $this;
    }

    public function getDateOfCreation(): ?\DateTimeImmutable
    {
        return $this->dateOfCreation;
    }

    public function setDateOfCreation(\DateTimeImmutable $dateOfCreation): static
    {
        $this->dateOfCreation = $dateOfCreation;
        return $this;
    }

    public function getDateOfUpdate(): ?\DateTimeImmutable
    {
        return $this->dateOfUpdate;
    }

    public function setDateOfUpdate(\DateTimeImmutable $dateOfUpdate): static
    {
        $this->dateOfUpdate = $dateOfUpdate;
        return $this;
    }
}
