<?php
declare(strict_types=1);

final class Validator
{
    private array $errors = [];

    public function __construct(private array $input)
    {
    }

    /** Returns the trimmed text, or '' and records an error. */
    public function text(string $field, int $max, int $min = 1): string
    {
        $value = $this->input[$field] ?? '';
        $value = is_string($value) ? trim($value) : '';
        $length = mb_check_encoding($value, 'UTF-8') ? mb_strlen($value, 'UTF-8') : -1;
        if ($length < $min || $length > $max) {
            $this->errors[$field] = "Enter between $min and $max characters.";
            return '';
        }
        return $value;
    }

    public function email(string $field): string
    {
        $value = strtolower($this->text($field, 150));
        if ($value !== '' && filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            $this->errors[$field] = 'Enter a valid email address.';
            return '';
        }
        return $value;
    }

    public function oneOf(string $field, array $allowed): string
    {
        $value = $this->input[$field] ?? null;
        if (!in_array($value, $allowed, true)) {
            $this->errors[$field] = 'Choose a valid option.';
            return '';
        }
        return $value;
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
