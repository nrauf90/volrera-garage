<?php

declare(strict_types=1);

namespace App\Core;

final class Validator
{
    private array $errors = [];

    public function __construct(private array $data)
    {
    }

    public static function make(array $data): self
    {
        return new self($data);
    }

    public function required(string $field, string $label = ''): self
    {
        $label = $label ?: $field;
        $value = $this->data[$field] ?? null;
        if ($value === null || trim((string) $value) === '') {
            $this->errors[$field] = "{$label} is required.";
        }
        return $this;
    }

    public function email(string $field, string $label = ''): self
    {
        $label = $label ?: $field;
        $value = trim((string) ($this->data[$field] ?? ''));
        if ($value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = "{$label} must be a valid email.";
        }
        return $this;
    }

    public function phone(string $field, string $label = ''): self
    {
        $label = $label ?: $field;
        $value = preg_replace('/\D+/', '', (string) ($this->data[$field] ?? ''));
        if ($value !== '' && (strlen($value) < 10 || strlen($value) > 15)) {
            $this->errors[$field] = "{$label} must be a valid phone number.";
        }
        return $this;
    }

    public function zip(string $field, string $label = ''): self
    {
        $label = $label ?: $field;
        $value = trim((string) ($this->data[$field] ?? ''));
        if ($value !== '' && !preg_match('/^\d{5}(-\d{4})?$/', $value)) {
            $this->errors[$field] = "{$label} must be a valid ZIP code.";
        }
        return $this;
    }

    public function date(string $field, string $label = ''): self
    {
        $label = $label ?: $field;
        $value = trim((string) ($this->data[$field] ?? ''));
        if ($value === '') {
            return $this;
        }
        $dt = \DateTime::createFromFormat('Y-m-d', $value);
        if (!$dt || $dt->format('Y-m-d') !== $value) {
            $this->errors[$field] = "{$label} must be a valid date.";
        }
        return $this;
    }

    public function futureOrToday(string $field, string $label = ''): self
    {
        $label = $label ?: $field;
        $value = trim((string) ($this->data[$field] ?? ''));
        if ($value === '') {
            return $this;
        }
        $today = (new \DateTime('today'))->format('Y-m-d');
        if ($value < $today) {
            $this->errors[$field] = "{$label} cannot be in the past.";
        }
        return $this;
    }

    public function in(string $field, array $allowed, string $label = ''): self
    {
        $label = $label ?: $field;
        $value = (string) ($this->data[$field] ?? '');
        if ($value !== '' && !in_array($value, $allowed, true)) {
            $this->errors[$field] = "{$label} is invalid.";
        }
        return $this;
    }

    public function integerRange(string $field, int $min, int $max, string $label = ''): self
    {
        $label = $label ?: $field;
        $value = $this->data[$field] ?? null;
        if ($value === null || $value === '') {
            return $this;
        }
        if (!ctype_digit((string) $value) || (int) $value < $min || (int) $value > $max) {
            $this->errors[$field] = "{$label} must be between {$min} and {$max}.";
        }
        return $this;
    }

    public function maxLength(string $field, int $max, string $label = ''): self
    {
        $label = $label ?: $field;
        $value = (string) ($this->data[$field] ?? '');
        if (mb_strlen($value) > $max) {
            $this->errors[$field] = "{$label} must be at most {$max} characters.";
        }
        return $this;
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(): string
    {
        return reset($this->errors) ?: 'Validation failed.';
    }

    public function value(string $field, mixed $default = null): mixed
    {
        return $this->data[$field] ?? $default;
    }

    public function all(): array
    {
        return $this->data;
    }
}
