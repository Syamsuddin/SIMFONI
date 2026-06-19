<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Lightweight rule-based validator.
 *
 * Supported rules: required, email, min:n, max:n, confirmed, in:a,b.
 * Rules are given per field as a pipe-delimited string or an array of strings,
 * e.g. ['username' => 'required|min:3', 'role' => ['required','in:ADMIN,AUDITOR']].
 */
final class Validator
{
    /** @var array<string,array<int,string>> field => list of error messages */
    private array $errors = [];

    private bool $validated = false;

    /**
     * @param array<string,mixed> $data
     * @param array<string,string|array<int,string>> $rules
     */
    public function __construct(
        private readonly array $data,
        private readonly array $rules,
    ) {
    }

    public function fails(): bool
    {
        $this->run();

        return $this->errors !== [];
    }

    /**
     * @return array<string,array<int,string>>
     */
    public function errors(): array
    {
        $this->run();

        return $this->errors;
    }

    /**
     * The subset of input keyed by validated fields (rule keys), excluding the
     * synthetic *_confirmation helper fields.
     *
     * @return array<string,mixed>
     */
    public function validated(): array
    {
        $this->run();
        $out = [];
        foreach (array_keys($this->rules) as $field) {
            if (array_key_exists($field, $this->data)) {
                $out[$field] = $this->data[$field];
            }
        }

        return $out;
    }

    private function run(): void
    {
        if ($this->validated) {
            return;
        }
        $this->validated = true;

        foreach ($this->rules as $field => $ruleSet) {
            foreach ($this->normalizeRules($ruleSet) as $rule) {
                [$name, $arg] = $this->parseRule($rule);
                $this->applyRule($field, $name, $arg);
            }
        }
    }

    /**
     * @param string|array<int,string> $ruleSet
     * @return array<int,string>
     */
    private function normalizeRules(string|array $ruleSet): array
    {
        if (is_array($ruleSet)) {
            return $ruleSet;
        }

        return $ruleSet === '' ? [] : explode('|', $ruleSet);
    }

    /**
     * @return array{0:string,1:string}
     */
    private function parseRule(string $rule): array
    {
        $pos = strpos($rule, ':');
        if ($pos === false) {
            return [$rule, ''];
        }

        return [substr($rule, 0, $pos), substr($rule, $pos + 1)];
    }

    private function applyRule(string $field, string $name, string $arg): void
    {
        $value = $this->data[$field] ?? null;
        $label = $this->label($field);

        switch ($name) {
            case 'required':
                if ($this->isEmpty($value)) {
                    $this->addError($field, "{$label} wajib diisi.");
                }
                break;

            case 'email':
                if (!$this->isEmpty($value)
                    && filter_var((string) $value, FILTER_VALIDATE_EMAIL) === false) {
                    $this->addError($field, "{$label} harus berupa alamat email yang valid.");
                }
                break;

            case 'min':
                $min = (int) $arg;
                if (!$this->isEmpty($value) && $this->length($value) < $min) {
                    $this->addError($field, "{$label} minimal {$min} karakter.");
                }
                break;

            case 'max':
                $max = (int) $arg;
                if (!$this->isEmpty($value) && $this->length($value) > $max) {
                    $this->addError($field, "{$label} maksimal {$max} karakter.");
                }
                break;

            case 'confirmed':
                // Lewati saat kosong (mirror min/max/email/in); 'required' yang
                // menangani field wajib, sehingga tidak ada error palsu pada input kosong.
                if ($this->isEmpty($value)) {
                    break;
                }
                $confirmation = $this->data[$field . '_confirmation'] ?? null;
                if ((string) $value !== (string) $confirmation) {
                    $this->addError($field, "Konfirmasi {$label} tidak cocok.");
                }
                break;

            case 'in':
                $allowed = $arg === '' ? [] : explode(',', $arg);
                if (!$this->isEmpty($value) && !in_array((string) $value, $allowed, true)) {
                    $this->addError($field, "{$label} berisi pilihan yang tidak valid.");
                }
                break;

            default:
                // Unknown rules are ignored to stay forgiving.
                break;
        }
    }

    private function isEmpty(mixed $value): bool
    {
        if ($value === null) {
            return true;
        }
        if (is_string($value)) {
            return trim($value) === '';
        }
        if (is_array($value)) {
            return $value === [];
        }

        return false;
    }

    private function length(mixed $value): int
    {
        if (is_array($value)) {
            return count($value);
        }

        return mb_strlen((string) $value);
    }

    private function label(string $field): string
    {
        return ucfirst(str_replace('_', ' ', $field));
    }

    private function addError(string $field, string $message): void
    {
        $this->errors[$field][] = $message;
    }
}
