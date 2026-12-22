<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Dto\Config;

/**
 * DTO pour une étape du tunnel de création de produit
 * Les noms des propriétés correspondent exactement aux clés du JSON
 */
readonly class TunnelStepDto
{
    public function __construct(
        public int $step,
        public ?string $tab_title = null,
        public ?string $title = null,
        public ?string $desc = null,
        public ?string $image_1 = null,
        public ?string $image_2 = null,
        public ?string $image_3 = null,
        public ?string $image_easy = null,
        public ?string $text_1 = null,
        public ?string $text_2 = null,
        public ?string $text_3 = null,
        public ?string $text_IA1 = null,
        public ?string $text_IA2 = null,
        public ?string $text_IA3 = null,
        public ?string $text_IA4 = null,
        public ?string $text_IA5 = null,
        public ?string $text_IA6 = null,
        public ?string $exemple = null,
        public ?string $mail_object = null,
        public ?string $mail_body = null,
        public ?string $button_next = null,
        public ?string $button_validate = null,
        public ?string $button_mailto = null,
        public ?string $text_button_mailto = null,
        public ?array $tags = null,
        public ?string $button_1_image = null,
        public ?string $button_1_title = null,
        public ?string $button_1_value = null,
        public ?string $button_2_image = null,
        public ?string $button_2_title = null,
        public ?string $button_2_value = null,
        public ?string $button_3_image = null,
        public ?string $button_3_title = null,
        public ?string $button_3_value = null,
        // Champs pour l'étape 3
        public ?string $title_1 = null,
        public ?string $title_2 = null,
        public ?string $title_3 = null,
    ) {
    }

    /**
     * Crée une instance à partir d'un tableau associatif
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['step'],
            $data['tab_title'] ?? null,
            $data['title'] ?? null,
            $data['desc'] ?? null,
            $data['image_1'] ?? null,
            $data['image_2'] ?? null,
            $data['image_3'] ?? null,
            $data['image_easy'] ?? null,
            $data['text_1'] ?? null,
            $data['text_2'] ?? null,
            $data['text_3'] ?? null,
            $data['text_IA1'] ?? null,
            $data['text_IA2'] ?? null,
            $data['text_IA3'] ?? null,
            $data['text_IA4'] ?? null,
            $data['text_IA5'] ?? null,
            $data['text_IA6'] ?? null,
            $data['exemple'] ?? null,
            $data['mail_object'] ?? null,
            $data['mail_body'] ?? null,
            $data['button_next'] ?? null,
            $data['button_validate'] ?? null,
            $data['button_mailto'] ?? null,
            $data['text_button_mailto'] ?? null,
            $data['tags'] ?? null,
            $data['button_1_image'] ?? null,
            $data['button_1_title'] ?? null,
            $data['button_1_value'] ?? null,
            $data['button_2_image'] ?? null,
            $data['button_2_title'] ?? null,
            $data['button_2_value'] ?? null,
            $data['button_3_image'] ?? null,
            $data['button_3_title'] ?? null,
            $data['button_3_value'] ?? null,
            $data['title_1'] ?? null,
            $data['title_2'] ?? null,
            $data['title_3'] ?? null,
        );
    }

    /**
     * Convertit en tableau associatif
     */
    public function toArray(): array
    {
        $result = [
            'step' => $this->step,
        ];

        if ($this->tab_title !== null) $result['tab_title'] = $this->tab_title;
        if ($this->title !== null) $result['title'] = $this->title;
        if ($this->desc !== null) $result['desc'] = $this->desc;
        if ($this->image_1 !== null) $result['image_1'] = $this->image_1;
        if ($this->image_2 !== null) $result['image_2'] = $this->image_2;
        if ($this->image_3 !== null) $result['image_3'] = $this->image_3;
        if ($this->image_easy !== null) $result['image_easy'] = $this->image_easy;
        if ($this->text_1 !== null) $result['text_1'] = $this->text_1;
        if ($this->text_2 !== null) $result['text_2'] = $this->text_2;
        if ($this->text_3 !== null) $result['text_3'] = $this->text_3;
        if ($this->text_IA1 !== null) $result['text_IA1'] = $this->text_IA1;
        if ($this->text_IA2 !== null) $result['text_IA2'] = $this->text_IA2;
        if ($this->text_IA3 !== null) $result['text_IA3'] = $this->text_IA3;
        if ($this->text_IA4 !== null) $result['text_IA4'] = $this->text_IA4;
        if ($this->text_IA5 !== null) $result['text_IA5'] = $this->text_IA5;
        if ($this->text_IA6 !== null) $result['text_IA6'] = $this->text_IA6;
        if ($this->exemple !== null) $result['exemple'] = $this->exemple;
        if ($this->mail_object !== null) $result['mail_object'] = $this->mail_object;
        if ($this->mail_body !== null) $result['mail_body'] = $this->mail_body;
        if ($this->button_next !== null) $result['button_next'] = $this->button_next;
        if ($this->button_validate !== null) $result['button_validate'] = $this->button_validate;
        if ($this->button_mailto !== null) $result['button_mailto'] = $this->button_mailto;
        if ($this->text_button_mailto !== null) $result['text_button_mailto'] = $this->text_button_mailto;
        if ($this->tags !== null) $result['tags'] = $this->tags;
        if ($this->button_1_image !== null) $result['button_1_image'] = $this->button_1_image;
        if ($this->button_1_title !== null) $result['button_1_title'] = $this->button_1_title;
        if ($this->button_1_value !== null) $result['button_1_value'] = $this->button_1_value;
        if ($this->button_2_image !== null) $result['button_2_image'] = $this->button_2_image;
        if ($this->button_2_title !== null) $result['button_2_title'] = $this->button_2_title;
        if ($this->button_2_value !== null) $result['button_2_value'] = $this->button_2_value;
        if ($this->button_3_image !== null) $result['button_3_image'] = $this->button_3_image;
        if ($this->button_3_title !== null) $result['button_3_title'] = $this->button_3_title;
        if ($this->button_3_value !== null) $result['button_3_value'] = $this->button_3_value;
        if ($this->title_1 !== null) $result['title_1'] = $this->title_1;
        if ($this->title_2 !== null) $result['title_2'] = $this->title_2;
        if ($this->title_3 !== null) $result['title_3'] = $this->title_3;

        return $result;
    }

    /**
     * Récupère une étape par son numéro
     */
    public static function getStepByNumber(TunnelConfigDto $config, int $stepNumber): ?self
    {
        foreach ($config->steps as $step) {
            if ($step->step === $stepNumber) {
                return $step;
            }
        }
        return null;
    }

    /**
     * Vérifie si une étape existe
     */
    public function hasTag(int $index): bool
    {
        return isset($this->tags[$index - 1]);
    }

    /**
     * Récupère un tag par index
     */
    public function getTag(int $index): ?array
    {
        return $this->tags[$index - 1] ?? null;
    }
}
