<?php

class Validator
{
    private $errors = [];

    public function required($field, $value, $label)
    {
        if (trim((string)$value) === '') $this->errors[$field] = "$label is required.";
        return $this;
    }

    public function email($field, $value, $label = 'Email')
    {
        if (strlen($value) > 150 || !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = "$label is invalid or exceeds 150 characters.";
        }
        return $this;
    }

    public function max($field, $value, $max, $label)
    {
        if (preg_match_all('/./us', $value) > $max || !preg_match('//u', $value)) {
            $this->errors[$field] = "$label must contain at most $max valid Unicode characters.";
        }
        return $this;
    }

    public function phone($field, $value)
    {
        if ($value !== '' && !preg_match('/\A[+0-9][0-9 ().-]{6,24}\z/', $value)) {
            $this->errors[$field] = 'Invalid phone number.';
        }
        return $this;
    }

    public function password($field, $value)
    {
        if (strlen($value) > 72 || strpos($value, "\0") !== false
            || !preg_match('/\A.{8,}\z/us', $value) || trim($value) === '') {
            $this->errors[$field] = 'Password must be at least 8 characters and at most 72 bytes.';
        }
        return $this;
    }

    public function match($field, $value, $expected)
    {
        if ($value !== $expected) $this->errors[$field] = 'Passwords do not match.';
        return $this;
    }

    public function fails() { return !empty($this->errors); }

    public function errors() { return $this->errors; }
}
