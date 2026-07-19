<?php

namespace App\Entity;

use App\Entity\MusicProvider\SpotifyCredential;
use App\Entity\MusicProvider\YoutubeMusicCredential;
use App\Repository\MusicProviderCredentialRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MusicProviderCredentialRepository::class)]
#[ORM\InheritanceType('SINGLE_TABLE')]
#[ORM\DiscriminatorColumn(name: 'type', type: 'string')]
#[ORM\DiscriminatorMap(
    [
        'spotify'       => SpotifyCredential::class,
        'youtube_music' => YoutubeMusicCredential::class
    ])]
abstract class MusicProviderCredential
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'musicProviders')]
    #[ORM\JoinColumn(nullable: false)]
    protected ?User $owner = null;

    #[ORM\Column(length: 2500, nullable: false)]
    private ?string $token = null;

    #[ORM\Column(length: 2500, nullable: true)]
    private ?string $refreshToken = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOwner(): ?User
    {
        return $this->owner;
    }

    public function setOwner(?User $owner): static
    {
        $this->owner = $owner;

        return $this;
    }

    public function getToken(): ?string
    {
        return $this->token;
    }

    public function setToken(?string $token): static
    {
        $this->token = $token;

        return $this;
    }

    public function getRefreshToken(): ?string
    {
        return $this->refreshToken;
    }

    public function setRefreshToken(?string $refreshToken): static 
    {
        $this->refreshToken = $refreshToken;

        return $this;
    }
}
