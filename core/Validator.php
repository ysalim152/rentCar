<?php

class Validator
{
    private array $errors = [];

    private array $dataBeingValidated = [];

    public function validate(array $data, array $rules): bool
    {
        $this->errors = [];
        $this->dataBeingValidated = $data;

        foreach ($rules as $field => $fieldRules) {
            $value = $data[$field] ?? '';

            foreach ($fieldRules as $rule => $params) {
                $this->applyRule($field, $value, $rule, $params);
            }
        }

        return empty($this->errors);
    }

    private function applyRule(string $field, mixed $value, string $rule, mixed $params): void
    {
        match ($rule) {
            'required' => $this->validateRequired($field, $value),
            'email' => $this->validateEmail($field, $value),
            'min' => $this->validateMin($field, $value, $params),
            'max' => $this->validateMax($field, $value, $params),
            'minLength' => $this->validateMinLength($field, $value, $params),
            'maxLength' => $this->validateMaxLength($field, $value, $params),
            'match' => $this->validateMatch($field, $value, $params),
            'unique' => $this->validateUnique($field, $value, $params),
            'numeric' => $this->validateNumeric($field, $value),
            'integer' => $this->validateInteger($field, $value),
            default => null,
        };
    }

    private function validateRequired(string $field, mixed $value): void
    {
        if (empty($value)) {
            $this->addError($field, "Le champ '$field' est obligatoire.");
        }
    }

    private function validateEmail(string $field, mixed $value): void
    {
        if (!empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->addError($field, "Le champ '$field' doit être une adresse email valide.");
        }
    }

    private function validateMin(string $field, mixed $value, mixed $min): void
    {
        if (!empty($value) && $value < $min) {
            $this->addError($field, "Le champ '$field' doit être au minimum $min.");
        }
    }

    private function validateMax(string $field, mixed $value, mixed $max): void
    {
        if (!empty($value) && $value > $max) {
            $this->addError($field, "Le champ '$field' doit être au maximum $max.");
        }
    }

    private function validateMinLength(string $field, mixed $value, int $minLength): void
    {
        if (!empty($value) && strlen($value) < $minLength) {
            $this->addError($field, "Le champ '$field' doit contenir au minimum $minLength caractères.");
        }
    }

    private function validateMaxLength(string $field, mixed $value, int $maxLength): void
    {
        if (!empty($value) && strlen($value) > $maxLength) {
            $this->addError($field, "Le champ '$field' doit contenir au maximum $maxLength caractères.");
        }
    }

    private function validateMatch(string $field, mixed $value, string $fieldToMatch): void
    {
        if (!empty($value) && $value !== ($this->dataBeingValidated[$fieldToMatch] ?? '')) {
            $this->addError($field, "Le champ '$field' ne correspond pas à '$fieldToMatch'.");
        }
    }

    private function validateUnique(string $field, mixed $value, string $tableAndColumn): void
    {
        if (empty($value)) {
            return;
        }

        [$table, $column] = explode('.', $tableAndColumn);
        if (!$table || !$column) {
            return;
        }

        $db = Database::getInstance()->getConnection();
        $query = 'SELECT COUNT(*) FROM ' . $table . ' WHERE ' . $column . ' = :value';
        $stmt = $db->prepare($query);
        $stmt->execute(['value' => $value]);

        if ((int)$stmt->fetchColumn() > 0) {
            $this->addError($field, "Le champ '$field' est déjà utilisé.");
        }
    }

    private function validateNumeric(string $field, mixed $value): void
    {
        if (!empty($value) && !is_numeric($value)) {
            $this->addError($field, "Le champ '$field' doit être numérique.");
        }
    }

    private function validateInteger(string $field, mixed $value): void
    {
        if (!empty($value) && !is_int($value) && !ctype_digit((string)$value)) {
            $this->addError($field, "Le champ '$field' doit être un nombre entier.");
        }
    }

    private function addError(string $field, string $message): void
    {
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = [];
        }
        $this->errors[$field][] = $message;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function getErrorsFlat(): array
    {
        $flat = [];
        foreach ($this->errors as $fieldErrors) {
            $flat = array_merge($flat, $fieldErrors);
        }
        return $flat;
    }

    public function hasError(string $field): bool
    {
        return isset($this->errors[$field]) && !empty($this->errors[$field]);
    }

    public function getError(string $field): ?string
    {
        return $this->errors[$field][0] ?? null;
    }

    public static function sanitize(string $value): string
    {
        return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
    }

    public static function sanitizeArray(array $data): array
    {
        return array_map(function ($value) {
            if (is_string($value)) {
                return self::sanitize($value);
            }
            return $value;
        }, $data);
    }
}
