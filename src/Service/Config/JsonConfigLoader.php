<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Service\Config;

use App\Exception\ConfigValidationException;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

/**
 * Service de chargement et validation des configurations JSON
 * Utilise une validation basique PHP (peut être étendu avec justinrainbow/json-schema)
 */
readonly class JsonConfigLoader implements ConfigLoaderInterface
{
    public function __construct(
        private ParameterBagInterface $params,
    ) {
    }

    /**
     * @inheritDoc
     */
    public function load(string $configPath, ?string $schemaPath = null): array
    {
        $fullPath = $this->getFullPath($configPath);
        
        if (!file_exists($fullPath)) {
            throw new \RuntimeException(sprintf("Config file not found: %s", $fullPath));
        }

        $content = file_get_contents($fullPath);
        if ($content === false) {
            throw new \RuntimeException(sprintf("Cannot read config file: %s", $fullPath));
        }

        $data = json_decode($content, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \RuntimeException(
                sprintf("Invalid JSON in %s: %s", $fullPath, json_last_error_msg())
            );
        }

        if ($schemaPath !== null) {
            $this->validate($data, $schemaPath);
        }

        return $data;
    }

    /**
     * @inheritDoc
     */
    public function loadWithSchema(string $configPath, string $schemaPath): array
    {
        return $this->load($configPath, $schemaPath);
    }

    /**
     * @inheritDoc
     */
    public function validate(array $data, string $schemaPath): array
    {
        $fullSchemaPath = $this->getFullPath($schemaPath);
        
        if (!file_exists($fullSchemaPath)) {
            throw new \RuntimeException(sprintf("Schema file not found: %s", $fullSchemaPath));
        }

        $schema = json_decode(file_get_contents($fullSchemaPath), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \RuntimeException(
                sprintf("Invalid JSON schema in %s: %s", $fullSchemaPath, json_last_error_msg())
            );
        }

        $errors = $this->validateAgainstSchema($data, $schema);
        
        if (!empty($errors)) {
            throw new ConfigValidationException($schemaPath, $errors);
        }

        return $data;
    }

    /**
     * Convertit un chemin relatif en chemin absolu
     */
    private function getFullPath(string $path): string
    {
        if (str_starts_with($path, '/')) {
            return $path;
        }
        return $this->params->get('kernel.project_dir') . '/' . ltrim($path, '/');
    }

    /**
     * Valide des données contre un schéma JSON (implémentation basique)
     *
     * Note: En PHP, après json_decode(..., true), les objets JSON deviennent des arrays.
     * Donc on traite "object" et "array" de manière interchangeable.
     *
     * @param array $data Données à valider
     * @param array $schema Schéma JSON
     * @return string[] Liste des erreurs
     */
    private function validateAgainstSchema(array $data, array $schema): array
    {
        $errors = [];

        // Vérifie le type
        // En PHP, json_decode(..., true) convertit les objets JSON en arrays
        // Donc on accepte "object" pour les arrays associatifs
        if (isset($schema['type'])) {
            $expectedTypes = is_array($schema['type']) ? $schema['type'] : [$schema['type']];
            $isObjectOrArray = in_array('object', $expectedTypes) || in_array('array', $expectedTypes);
            
            if ($isObjectOrArray && !is_array($data)) {
                $errors[] = "Expected object or array, got " . gettype($data);
            } elseif (!in_array('object', $expectedTypes) && !in_array('array', $expectedTypes) && !in_array(gettype($data), $expectedTypes)) {
                $errors[] = "Expected type " . implode(', ', $expectedTypes) . ", got " . gettype($data);
            }
        }

        // Vérifie les propriétés requises
        if (isset($schema['required']) && is_array($schema['required'])) {
            foreach ($schema['required'] as $requiredField) {
                if (!array_key_exists($requiredField, $data)) {
                    $errors[] = "Missing required field: '{$requiredField}'";
                }
            }
        }

        // Vérifie les propriétés
        if (isset($schema['properties']) && is_array($schema['properties'])) {
            foreach ($schema['properties'] as $field => $fieldSchema) {
                if (array_key_exists($field, $data)) {
                    $fieldErrors = $this->validateField($data[$field], $fieldSchema, "{$field}");
                    $errors = array_merge($errors, $fieldErrors);
                }
            }
        }

        // Vérifie les items pour les arrays
        if (isset($schema['items']) && isset($schema['type']) && $schema['type'] === 'array') {
            $itemSchema = $schema['items'];
            if (isset($itemSchema['$ref'])) {
                // Résoudre la référence
                $ref = $itemSchema['$ref'];
                if (str_starts_with($ref, '#/definitions/')) {
                    $defName = substr($ref, strlen('#/definitions/'));
                    if (isset($schema['definitions'][$defName])) {
                        $itemSchema = $schema['definitions'][$defName];
                    }
                }
            }
            foreach ($data as $index => $item) {
                $itemErrors = $this->validateAgainstSchema($item, $itemSchema);
                foreach ($itemErrors as $error) {
                    $errors[] = "[{$index}] {$error}";
                }
            }
        }

        // Vérifie additionalProperties
        if (isset($schema['additionalProperties']) && $schema['additionalProperties'] === false) {
            $allowedProperties = isset($schema['properties']) ? array_keys($schema['properties']) : [];
            foreach (array_keys($data) as $key) {
                if (!in_array($key, $allowedProperties, true)) {
                    $errors[] = "Unexpected property: '{$key}'";
                }
            }
        }

        // Vérifie minItems pour les arrays
        if (isset($schema['minItems']) && is_array($data) && count($data) < $schema['minItems']) {
            $errors[] = "Array must have at least {$schema['minItems']} items, got " . count($data);
        }

        // Vérifie minProperties pour les objects
        if (isset($schema['minProperties']) && is_array($data) && count($data) < $schema['minProperties']) {
            $errors[] = "Object must have at least {$schema['minProperties']} properties, got " . count($data);
        }

        // Vérifie minimum pour les nombres
        if (isset($schema['minimum']) && is_numeric($data)) {
            if ($data < $schema['minimum']) {
                $errors[] = "Value {$data} is less than minimum {$schema['minimum']}";
            }
        }

        // Vérifie maxLength pour les strings
        if (isset($schema['maxLength']) && is_string($data)) {
            if (strlen($data) > $schema['maxLength']) {
                $errors[] = "String length exceeds maximum of {$schema['maxLength']}";
            }
        }

        // Vérifie minLength pour les strings
        if (isset($schema['minLength']) && is_string($data)) {
            if (strlen($data) < $schema['minLength']) {
                $errors[] = "String length is less than minimum of {$schema['minLength']}";
            }
        }

        return $errors;
    }

    /**
     * Valide un champ individuel
     */
    private function validateField(mixed $value, array $schema, string $fieldPath): array
    {
        $errors = [];

        // Vérifie le type
        if (isset($schema['type'])) {
            $actualType = gettype($value);
            if ($value === null) {
                $actualType = 'null';
            } elseif (is_array($value)) {
                $actualType = 'array';
            } elseif (is_int($value)) {
                $actualType = 'integer';
            } elseif (is_float($value)) {
                $actualType = 'number';
            }

            $expectedTypes = is_array($schema['type']) ? $schema['type'] : [$schema['type']];
            
            // En PHP, les objets JSON deviennent des arrays après json_decode(..., true)
            // Donc on accepte "array" quand "object" est attendu
            $normalizedExpectedTypes = [];
            foreach ($expectedTypes as $type) {
                $normalizedExpectedTypes[] = $type;
                if ($type === 'object') {
                    $normalizedExpectedTypes[] = 'array';
                }
            }
            
            if (!in_array($actualType, $normalizedExpectedTypes, true)) {
                $errors[] = "Field '{$fieldPath}': Expected type " . implode(', ', $expectedTypes) . ", got {$actualType}";
            }
        }

        // Vérifie les sous-propriétés pour les objects
        if (isset($schema['properties']) && is_array($value)) {
            foreach ($schema['properties'] as $subField => $subSchema) {
                if (array_key_exists($subField, $value)) {
                    $subErrors = $this->validateField($value[$subField], $subSchema, "{$fieldPath}.{$subField}");
                    $errors = array_merge($errors, $subErrors);
                }
            }
        }

        // Vérifie les items pour les arrays
        if (isset($schema['items']) && is_array($value)) {
            $itemSchema = $schema['items'];
            if (isset($itemSchema['$ref'])) {
                // Pour simplifier, on saute la validation des références dans cette implémentation basique
                return $errors;
            }
            foreach ($value as $index => $item) {
                $itemErrors = $this->validateAgainstSchema($item, $itemSchema);
                foreach ($itemErrors as $error) {
                    $errors[] = "Field '{$fieldPath}[{$index}]': {$error}";
                }
            }
        }

        // Vérifie les propriétés requises pour les objects
        if (isset($schema['required']) && is_array($schema['required']) && is_array($value)) {
            foreach ($schema['required'] as $requiredField) {
                if (!array_key_exists($requiredField, $value)) {
                    $errors[] = "Field '{$fieldPath}': Missing required field '{$requiredField}'";
                }
            }
        }

        return $errors;
    }
}
