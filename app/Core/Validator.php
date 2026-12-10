<?php
namespace App\Core;

class Validator {
    protected array $data;
    protected array $errors = [];

    public function __construct(array $data) {
        $this->data = $data;
    }

    public function validate(array $rules): bool {
        foreach ($rules as $field => $ruleList) {
            $rulesArray = explode('|', $ruleList);
            $value = $this->data[$field] ?? null;

            foreach ($rulesArray as $rule) {
                if ($rule === 'required' && (empty($value) && $value !== '0')) {
                    $this->errors[$field] = ucfirst($field) . ' is required.';
                }
                if ($rule === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->errors[$field] = 'Invalid email address format.';
                }
                if (str_starts_with($rule, 'min:')) {
                    $min = (int)substr($rule, 4);
                    if (strlen($value ?? '') < $min) {
                        $this->errors[$field] = ucfirst($field) . " must be at least {$min} characters.";
                    }
                }
                if (str_starts_with($rule, 'numeric') && !is_numeric($value)) {
                    $this->errors[$field] = ucfirst($field) . ' must be a numeric value.';
                }
            }
        }
        return empty($this->errors);
    }

    public function errors(): array {
        return $this->errors;
    }
}
