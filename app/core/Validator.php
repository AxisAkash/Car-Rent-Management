<?php
class Validator
{
    public array $errors = [];

    public function required(string $field, mixed $value, string $label): self
    {
        if (trim((string)$value) === '') {
            $this->errors[$field] = "$label is required.";
        }
        return $this;
    }

    public function email(string $field, mixed $value): self
    {
        if ($value && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = 'Please enter a valid email address.';
        }
        return $this;
    }

    public function min(string $field, mixed $value, int $length, string $label): self
    {
        if (strlen((string)$value) < $length) {
            $this->errors[$field] = "$label must be at least {$length} characters.";
        }
        return $this;
    }

    public function positiveNumber(string $field, mixed $value, string $label): self
    {
        if (!is_numeric($value) || (float)$value <= 0) {
            $this->errors[$field] = "$label must be greater than 0.";
        }
        return $this;
    }

    public function in(string $field, mixed $value, array $allowed, string $label): self
    {
        if (!in_array($value, $allowed, true)) {
            $this->errors[$field] = "$label is invalid.";
        }
        return $this;
    }

    public function validDateRange(string $start, string $end): self
    {
        $today = date('Y-m-d');
        if (!$start || !$end) {
            $this->errors['dates'] = 'Start date and end date are required.';
            return $this;
        }
        if ($start < $today) {
            $this->errors['start_date'] = 'Start date cannot be in the past.';
        }
        if ($end <= $start) {
            $this->errors['end_date'] = 'End date must be after start date.';
        }
        return $this;
    }

    public function passes(): bool
    {
        return empty($this->errors);
    }
}
