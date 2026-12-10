<?php

namespace App\DTOs\Produit;

readonly class UpdateProduitDTO
{
    public function __construct(
        public ?string $nom = null,
        public ?float $prix = null,
        public ?int $quantite = null,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            nom: isset($data['nom']) ? (string) $data['nom'] : null,
            prix: isset($data['prix']) ? (float) $data['prix'] : null,
            quantite: isset($data['quantite']) ? (int) $data['quantite'] : null,
        );
    }

    /**
     * @return array<string, string|float|int>
     */
    public function toArray(): array
    {
        return array_filter(
            [
                'nom' => $this->nom,
                'prix' => $this->prix,
                'quantite' => $this->quantite,
            ],
            static fn (mixed $value): bool => $value !== null
        );
    }
}