<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Exception;

/**
 * Exception levée lorsqu'une configuration JSON ne passe pas la validation du schéma
 */
class ConfigValidationException extends \RuntimeException
{
    private array $errors;

    public function __construct(string $configPath, array $errors)
    {
        $this->errors = $errors;
        $errorMessages = implode("\n", $errors);
        parent::__construct(
            sprintf("Validation failed for config file '%s':\n%s", $configPath, $errorMessages)
        );
    }

    /**
     * Récupère la liste des erreurs de validation
     *
     * @return string[]
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * Vérifie si c'est une erreur de validation
     */
    public static function isValidationException(\Throwable $e): bool
    {
        return $e instanceof self;
    }
}
