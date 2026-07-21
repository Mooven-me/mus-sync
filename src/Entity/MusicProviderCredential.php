<?php

namespace App\Entity;

use App\Entity\MusicProvider\SpotifyCredential;
use App\Entity\MusicProvider\YoutubeMusicCredential;
use App\Repository\MusicProviderCredentialRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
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

    /**
     * @var Collection<int, SyncronizedPlaylist>
     */
    #[ORM\OneToMany(targetEntity: SyncronizedPlaylist::class, mappedBy: 'musicProviderCredential', orphanRemoval: true)]
    private Collection $syncronizedPlaylists;

    public function __construct()
    {
        $this->syncronizedPlaylists = new ArrayCollection();
    }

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

    /**
     * @return Collection<int, SyncronizedPlaylist>
     */
    public function getSyncronizedPlaylists(): Collection
    {
        return $this->syncronizedPlaylists;
    }

    public function addSyncronizedPlaylist(SyncronizedPlaylist $syncronizedPlaylist): static
    {
        if (!$this->syncronizedPlaylists->contains($syncronizedPlaylist)) {
            $this->syncronizedPlaylists->add($syncronizedPlaylist);
            $syncronizedPlaylist->setMusicProviderCredential($this);
        }

        return $this;
    }

    public function removeSyncronizedPlaylist(SyncronizedPlaylist $syncronizedPlaylist): static
    {
        if ($this->syncronizedPlaylists->removeElement($syncronizedPlaylist)) {
            // set the owning side to null (unless already changed)
            if ($syncronizedPlaylist->getMusicProviderCredential() === $this) {
                $syncronizedPlaylist->setMusicProviderCredential(null);
            }
        }

        return $this;
    }
}
