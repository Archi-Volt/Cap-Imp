<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Dto\Config;

/**
 * DTO pour une colonne d'un registre
 */
readonly class RegistreColumnDto
{
    public function __construct(
        public string $label,
        public ?string $champ = null,
        public ?string $style = null,
    ) {
    }

    /**
     * Crée une instance à partir d'un tableau associatif
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['label'],
            $data['champ'] ?? null,
            $data['style'] ?? null,
        );
    }

    /**
     * Convertit en tableau associatif
     */
    public function toArray(): array
    {
        $result = [
            'label' => $this->label,
        ];

        if ($this->champ !== null) {
            $result['champ'] = $this->champ;
        }
        if ($this->style !== null) {
            $result['style'] = $this->style;
        }

        return $result;
    }
}
