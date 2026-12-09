<?php

/**
 * Server-side validation.
 * Rules are pipe-separated, e.g. 'required|max:100|phone'.
 */
class Validator
{
    private array $errors = [];

    public function __construct(private array $data, private array $rules)
    {
    }

    public function passes(): bool
    {
        foreach ($this->rules as $field => $ruleString) {
            $value = trim((string) ($this->data[$field] ?? ''));

            foreach (explode('|', $ruleString) as $rule) {
                [$name, $param] = array_pad(explode(':', $rule, 2), 2, null);

                if ($name !== 'required' && $value === '') {
                    continue; // optional and empty: skip the other rules
                }

                $message = $this->check($name, $param, $value, $field);
                if ($message !== null) {
                    $this->errors[$field] = $message;
                    break; // one message per field
                }
            }
        }
        return empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function addError(string $field, string $message): void
    {
        $this->errors[$field] = $message;
    }

    private function check(string $name, ?string $param, string $value, string $field): ?string
    {
        $label = ucfirst(str_replace('_', ' ', $field));

        return match ($name) {
            'required' => $value === '' ? "{$label} is required." : null,
            'max'      => mb_strlen($value) > (int) $param ? "{$label} must be at most {$param} characters." : null,
            'min'      => mb_strlen($value) < (int) $param ? "{$label} must be at least {$param} characters." : null,
            'email'    => filter_var($value, FILTER_VALIDATE_EMAIL) ? null : "{$label} must be a valid email.",
            'phone'    => preg_match('/^\+?[0-9]{9,15}$/', $value) ? null : "{$label} must be 9–15 digits.",
            'integer'  => ctype_digit($value) ? null : "{$label} is invalid.",
            'date'     => self::isDate($value) ? null : "{$label} must be a valid date.",
            'future'   => self::isDate($value) && $value >= date('Y-m-d') ? null : "{$label} cannot be in the past.",
            'time'     => preg_match('/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/', $value) ? null : "{$label} must be a valid time.",
            'in'       => in_array($value, explode(',', $param), true) ? null : "{$label} is invalid.",
            default    => null,
        };
    }

    private static function isDate(string $value): bool
    {
        $d = DateTime::createFromFormat('Y-m-d', $value);
        return $d && $d->format('Y-m-d') === $value;
    }
}
