<?php

namespace App\Entity;

use App\Entity\SpotifyProvider as EntitySpotifyProvider;
use App\Repository\MusicProviderRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MusicProviderRepository::class)]
#[ORM\InheritanceType('SINGLE_TABLE')]
#[ORM\DiscriminatorColumn(name: 'type', type: 'string')]
#[ORM\DiscriminatorMap(
    [
        'spotify'       => EntitySpotifyProvider::class,
        'youtube_music' => YoutubeMusicProvider::class
    ])]
class MusicProvider implements ProviderInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'musicProviders')]
    #[ORM\JoinColumn(nullable: false)]
    protected ?User $owner = null;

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
}
