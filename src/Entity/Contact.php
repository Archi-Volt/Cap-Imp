<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Entity;

use App\Repository\ContactRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ContactRepository::class)]
class Contact
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $emailContact = null;
    
    #[ORM\Column(nullable: true)]
    private ?bool $consent = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmailContact(): ?string
    {
        return $this->emailContact; 
    }

    public function setEmailContact(string $emailContact): static
    {
        $this->emailContact = $emailContact;
        return $this;
    }

    public function isConsent(): ?bool
    {
        return $this->consent;
    }

    public function setConsent(?bool $consent): static
    {
        $this->consent = $consent;

        return $this;
    }

}
