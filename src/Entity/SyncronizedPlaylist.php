<?php

namespace App\Entity;

use App\Repository\SyncronizedPlaylistRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SyncronizedPlaylistRepository::class)]
class SyncronizedPlaylist
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'syncronizedPlaylists')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $owner = null;

    #[ORM\ManyToOne(inversedBy: 'syncronizedPlaylists')]
    #[ORM\JoinColumn(nullable: false)]
    private ?MusicProviderCredential $musicProviderCredential = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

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

    public function getMusicProviderCredential(): ?MusicProviderCredential
    {
        return $this->musicProviderCredential;
    }

    public function setMusicProviderCredential(?MusicProviderCredential $musicProviderCredential): static
    {
        $this->musicProviderCredential = $musicProviderCredential;

        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }
}
