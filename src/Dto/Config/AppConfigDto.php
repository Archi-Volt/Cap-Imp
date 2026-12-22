<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Dto\Config;

/**
 * DTO pour la configuration globale de l'application (data/config.json)
 */
readonly class AppConfigDto
{
    public function __construct(
        public float $createProduct,
        public int $productPerPage,
        public array $seek,
        public array $time,
        public array $click,
        public array $open,
    ) {
    }

    /**
     * Crée une instance à partir d'un tableau associatif
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['create_product'] ?? 4.0,
            $data['product_per_page'] ?? 20,
            $data['seek'] ?? [],
            $data['time'] ?? [],
            $data['click'] ?? [],
            $data['open'] ?? [],
        );
    }

    /**
     * Convertit en tableau associatif
     */
    public function toArray(): array
    {
        return [
            'create_product' => $this->createProduct,
            'product_per_page' => $this->productPerPage,
            'seek' => $this->seek,
            'time' => $this->time,
            'click' => $this->click,
            'open' => $this->open,
        ];
    }
}
