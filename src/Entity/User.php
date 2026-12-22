<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_USERNAME', fields: ['username'])]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    private ?string $username = null;

    /**
     * @var list<string> The user roles
     */
    #[ORM\Column]
    private array $roles = [];

    /**
     * @var string The hashed password
     */
    #[ORM\Column]
    private ?string $password = null;

    /**
     * @var array json The profiles of the user
     */
    
    #[ORM\Column(type: Types::JSON, nullable: true)]
     private ?array $profiles = [] ;
    
    #[ORM\Column(type: Types::JSON, nullable: true)]
     private ?array $domains = [] ;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username): static
    {
        $this->username = $username;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->username;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }


    public function getProfiles(): ?array
    {
        // Retourne null si le tableau est vide (protection contre l'accès à $tags[0] inexistant)
        if (empty($this->profiles)) {
            return null;
        }
        
        $profiles = $this->profiles;
        
        // Supprime le { et le " au début du premier élément
        $profiles[0] = ltrim($profiles[0], '{"');
        // Supprime le " et le } à la fin du dernier élément
        $profiles[count($profiles) - 1] = rtrim($profiles[count($profiles) - 1], '"}');
        return $profiles;
    }

    public function setProfiles(?array $profiles): static
    {
        $this->profiles = $profiles ?? [];
        return $this;
    }

    public function getDomains(): ?array
    {
        // Retourne null si le tableau est vide (protection contre l'accès à $tags[0] inexistant)
        if (empty($this->domains)) {
            return null;
        }
        
        $domains = $this->domains;
        
        // Supprime le { et le " au début du premier élément
        $domains[0] = ltrim($domains[0], '{"');
        // Supprime le " et le } à la fin du dernier élément
        $domains[count($domains) - 1] = rtrim($domains[count($domains) - 1], '"}');
        return $domains;
    }

    public function setDomains(?array $domains): static
    {
        $this->domains = $domains ?? [];
        return $this;
    }




    /**
     * @see UserInterface
     */
    public function eraseCredentials(): void
    {
        // If you store any temporary, sensitive data on the user, clear it here
        // $this->plainPassword = null;
    }
}
