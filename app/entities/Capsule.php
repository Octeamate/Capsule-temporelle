<?php

declare(strict_types=1);

namespace App\entities;

class Capsule
{
    private ?int $idCapsule;
    private string $title;
    private string $message;
    private string $author;
    private ?string $dateCreation;
    private string $dateOuverture;
    private string $destinataire;
    private int $idTheme;
    private ?string $nomTheme;

    public function __construct(
        string $title,
        string $message,
        string $author,
        string $dateOuverture,
        string $destinataire,
        int $idTheme,
        ?int $idCapsule = null,
        ?string $dateCreation = null,
        ?string $nomTheme = null
    ) {
        $this->idCapsule = $idCapsule;
        $this->title = $title;
        $this->message = $message;
        $this->author = $author;
        $this->dateCreation = $dateCreation;
        $this->dateOuverture = $dateOuverture;
        $this->destinataire = $destinataire;
        $this->idTheme = $idTheme;
        $this->nomTheme = $nomTheme;
    }


    public function getIdCapsule(): ?int
    {
        return $this->idCapsule;
    }
    public function setIdCapsule(?int $idCapsule): self
    {
        $this->idCapsule = $idCapsule;

        return $this;
    }
    public function getTitle(): string
    {
        return $this->title;
    }
    public function setTitle(string $title): self
    {
        $this->title = $title;

        return $this;
    }
    public function getMessage(): string
    {
        return $this->message;
    }
    public function setMessage(string $message): self
    {
        $this->message = $message;

        return $this;
    }
    public function getAuthor(): string
    {
        return $this->author;
    }
    public function setAuthor(string $author): self
    {
        $this->author = $author;

        return $this;
    }
    public function getDateCreation(): ?string
    {
        return $this->dateCreation;
    }

    public function setDateCreation(?string $dateCreation): self
    {
        $this->dateCreation = $dateCreation;

        return $this;
    }

    public function getDateOuverture(): string
    {
        return $this->dateOuverture;
    }

    public function setDateOuverture(string $dateOuverture): self
    {
        $this->dateOuverture = $dateOuverture;

        return $this;
    }

    public function getDestinataire(): string
    {
        return $this->destinataire;
    }

    public function setDestinataire(string $destinataire): self
    {
        $this->destinataire = $destinataire;

        return $this;
    }

    public function getIdTheme(): int
    {
        return $this->idTheme;
    }

    public function setIdTheme(int $idTheme): self
    {
        $this->idTheme = $idTheme;

        return $this;
    }

    public function getNomTheme(): ?string
    {
        return $this->nomTheme;
    }

    public function setNomTheme(?string $nomTheme):  self
    {
        $this->nomTheme = $nomTheme;

        return $this;
    }
}
