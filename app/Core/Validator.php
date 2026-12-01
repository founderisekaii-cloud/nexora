<?php

declare(strict_types=1);

namespace Nexora\Core;

/**
 * Strict server-side input validator and sanitizer.
 */
final class Validator
{
    /** @var array<string, string> */
    private array $errors = [];
    /** @var array<string, mixed> */
    private array $validated = [];

    /**
     * @param array<string, mixed> $input
     * @param array<string, string> $rules Pipe-delimited rules: required|email|min:2|max:150|phone|url|in:a,b|accepted|date
     * @param array<string, string> $labels Optional human-friendly field labels
     */
    public function validate(array $input, array $rules, array $labels = []): bool
    {
        $this->errors = [];
        $this->validated = [];

        foreach ($rules as $field => $ruleStr) {
            $label = $labels[$field] ?? ucwords(str_replace('_', ' ', $field));
            $raw = $input[$field] ?? null;
            $val = is_string($raw) ? trim($raw) : $raw;
            $ruleList = array_filter(explode('|', $ruleStr));

            $isRequired = in_array('required', $ruleList, true);
            $isEmpty = ($val === null || $val === '' || (is_array($val) && count($val) === 0));

            if ($isEmpty) {
                if ($isRequired) {
                    $this->errors[$field] = "{$label} is required.";
                } elseif (in_array('accepted', $ruleList, true)) {
                    $this->errors[$field] = "You must accept {$label}.";
                } else {
                    $this->validated[$field] = null;
                }
                continue;
            }

            foreach ($ruleList as $rule) {
                if ($rule === 'required') {
                    continue;
                }

                if ($rule === 'accepted') {
                    $truthy = in_array(strtolower((string) $val), ['1', 'true', 'yes', 'on'], true);
                    if (!$truthy) {
                        $this->errors[$field] = "You must confirm {$label}.";
                        break;
                    }
                    $val = 1;
                    continue;
                }

                if ($rule === 'email') {
                    $strVal = (string) $val;
                    if (!filter_var($strVal, FILTER_VALIDATE_EMAIL) || strlen($strVal) > 190) {
                        $this->errors[$field] = "Please enter a valid email address for {$label}.";
                        break;
                    }
                    $val = strtolower($strVal);
                    continue;
                }

                if ($rule === 'phone') {
                    $strVal = (string) $val;
                    if (!preg_match('/^\+?[0-9\s\-\(\)]{7,25}$/', $strVal)) {
                        $this->errors[$field] = "Please enter a valid phone number for {$label}.";
                        break;
                    }
                    continue;
                }

                if ($rule === 'url') {
                    $strVal = (string) $val;
                    if (!filter_var($strVal, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $strVal)) {
                        $this->errors[$field] = "{$label} must be a valid http(s) URL.";
                        break;
                    }
                    continue;
                }

                if ($rule === 'integer') {
                    if (filter_var($val, FILTER_VALIDATE_INT) === false) {
                        $this->errors[$field] = "{$label} must be a whole number.";
                        break;
                    }
                    $val = (int) $val;
                    continue;
                }

                if ($rule === 'date') {
                    $dt = \DateTimeImmutable::createFromFormat('Y-m-d', (string) $val);
                    if ($dt === false || $dt->format('Y-m-d') !== (string) $val) {
                        $this->errors[$field] = "{$label} must be a valid date (YYYY-MM-DD).";
                        break;
                    }
                    continue;
                }

                if (str_starts_with($rule, 'min:')) {
                    $min = (int) substr($rule, 4);
                    $len = mb_strlen((string) $val, 'UTF-8');
                    if ($len < $min) {
                        $this->errors[$field] = "{$label} must be at least {$min} characters.";
                        break;
                    }
                    continue;
                }

                if (str_starts_with($rule, 'max:')) {
                    $max = (int) substr($rule, 4);
                    $len = mb_strlen((string) $val, 'UTF-8');
                    if ($len > $max) {
                        $this->errors[$field] = "{$label} must not exceed {$max} characters.";
                        break;
                    }
                    continue;
                }

                if (str_starts_with($rule, 'in:')) {
                    $allowed = explode(',', substr($rule, 3));
                    if (!in_array((string) $val, $allowed, true)) {
                        $this->errors[$field] = "Selected value for {$label} is invalid.";
                        break;
                    }
                    continue;
                }

                if ($rule === 'slug') {
                    if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', (string) $val)) {
                        $this->errors[$field] = "{$label} must be lowercase alphanumeric with hyphens only.";
                        break;
                    }
                    continue;
                }
            }

            if (!isset($this->errors[$field])) {
                // Strip control characters except newlines/tabs
                if (is_string($val)) {
                    $val = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $val) ?? $val;
                }
                $this->validated[$field] = $val;
            }
        }

        return empty($this->errors);
    }

    /** @return array<string, string> */
    public function errors(): array
    {
        return $this->errors;
    }

    /** @return array<string, mixed> */
    public function validated(): array
    {
        return $this->validated;
    }

    public function firstError(): string
    {
        return reset($this->errors) ?: 'Validation failed.';
    }
}
