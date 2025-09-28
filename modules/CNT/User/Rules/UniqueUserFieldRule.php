<?php

namespace CNT\User\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use CNT\User\Models\User;

class UniqueUserFieldRule implements ValidationRule
{
    protected string $field;

    public function __construct(string $field)
    {
        $this->field = $field;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (User::query()->where($this->field, $value)->whereNull('deleted_at')->exists()) {
            $fail("The {$this->field} has already been taken.");
        }
    }
}
