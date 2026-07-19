<?php

namespace App\Model\Provider;

class ProviderInformations {
    public function __construct(
        private string $name,
        private string $slug,
        private string $color, // hex color
        private string $logoUrl,
    )
    {
    }

    public function getName() : string {
        return $this->name;
    }

    /**
     * the hexadecimal color of the music provider
     */
    public function getColor() : string {
        return $this->color;
    }

    public function getLogoUrl() : string {
        return $this->logoUrl;
    }

    public function getSlug() : string {
        return $this->slug;
    }
}