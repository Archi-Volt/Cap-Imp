<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Entity;

use App\Repository\ProductRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $productName = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $productDescription = null;

    #[ORM\Column(type: Types::JSON, nullable: true)]
    private array $productScreenURL = [];

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $productInstructions = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $productTermsofuse = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $domaine = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nature = null;

    #[ORM\Column(nullable: true)]
    private ?bool $valide = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $url = null;

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $ranking = null;

    #[ORM\Column(type: Types::JSON, nullable: true)]
    private ?array $tags = null;

    #[ORM\Column(type: Types::JSON, nullable: true)]
    private ?array $concepts = [];

    #[ORM\Column(type: Types::JSON, nullable: true)]
    private ?array $other = [];

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProductName(): ?string
    {
        return $this->productName;
    }

    public function setProductName(string $productName): static
    {
        $this->productName = $productName;

        return $this;
    }

    public function getProductDescription(): ?string
    {
        return $this->productDescription;
    }

    public function setProductDescription(string $productDescription): static
    {
        $this->productDescription = $productDescription;

        return $this;
    }

    public function getProductScreenURL(): array
    {
        return $this->productScreenURL;
    }


    public function setProductScreenURL(?array $productScreenURL): static
    {
        $this->productScreenURL = $productScreenURL ?? [];

        return $this;
    }

    public function getProductInstructions(): ?string
    {
        return $this->productInstructions;
    }

    public function setProductInstructions(string $productInstructions): static
    {
        $this->productInstructions = $productInstructions;

        return $this;
    }

    public function getProductTermsofuse(): ?string
    {
        return $this->productTermsofuse;
    }

    public function setProductTermsofuse(string $productTermsofuse): static
    {
        $this->productTermsofuse = $productTermsofuse;

        return $this;
    }

    public function getDomaine(): ?string
    {
        return $this->domaine;
    }

    public function setDomaine(?string $domaine): static
    {
        $this->domaine = $domaine;

        return $this;
    }

    public function getNature(): ?string
    {
        return $this->nature;
    }

    public function setNature(?string $nature): static
    {
        $this->nature = $nature;

        return $this;
    }

    public function isValide(): ?bool
    {
        return $this->valide;
    }

    public function setValide(?bool $valide): static
    {
        $this->valide = $valide;

        return $this;
    }

    public function getRanking(): ?float
    {
        return $this->ranking;
    }

    public function setRanking(?float $ranking): self
    {
        $this->ranking = $ranking;
        return $this;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(?string $url): static
    {
        $this->url = $url;

        return $this;
    }

    public function getTags(): ?array
    {
        // Retourne null si le tableau est vide (protection contre l'accès à $tags[0] inexistant)
        if (empty($this->tags)) {
            return null;
        }
        $tags = $this->tags;
        // Supprime le { et le " au début du premier élément
        $tags[0] = ltrim($tags[0], '{"');
        // Supprime le " et le } à la fin du dernier élément
        $tags[count($tags) - 1] = rtrim($tags[count($tags) - 1], '"}');
        return $tags;
    }

    public function setTags(?array $tags): static
    {
        $this->tags = $tags ?? [];
        return $this;
    }

    public function getConcepts(): ?array
    {
        if ($this->concepts === null) {
            return null;
        }
        return array_map(function ($concept) {
            return trim($concept, '{}"');
        },
            $this->concepts);
    }

    public function setConcepts(?array $concepts): static
    {
        $this->concepts = $concepts ?? [];
        return $this;
    }

    public function getOther(): ?array
    {
        if (!$this->other || !isset($this->other[0])) return null;

        $result = [];
        $parts = explode("; ", $this->other[0]);
        foreach ($parts as $part) {
            $keyValue = explode(": ", $part, 2);
            if (count($keyValue) === 2) { // vérifie qu'on a bien une clé ET une valeur

                $result[trim($keyValue[0])] = trim($keyValue[1]); // trim() enlève les espaces autour
            }
        }
        return $result;
    }

    public function setOther(?array $other): static
    {
        $this->other = $other ?? [];
        return $this;
    }
}
