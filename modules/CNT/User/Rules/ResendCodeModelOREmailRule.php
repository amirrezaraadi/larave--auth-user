<?php

namespace CNT\User\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use CNT\User\Models\User;

class ResendCodeModelOREmailRule implements ValidationRule
{
    public string $type;
    public ?string $normalizedValue = null;

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (filter_var($value, FILTER_VALIDATE_EMAIL)) {
            // ✅
            if (! User::query()->where('email', $value)->exists()) {
                $fail('This email is already registered.');
                return;
            }

            $this->type = 'email';
            $this->normalizedValue = $value;

        } elseif (preg_match('/^(\+98|0)?9\d{9}$/', $value)) {
            // ✅ موبایل
            $normalizedPhone = $this->normalizePhone($value);

            if (! User::query()->where('mobile', $normalizedPhone)->exists()) {
                $fail('This mobile number is already registered.');
                return;
            }

            $this->type = 'mobile';
            $this->normalizedValue = $normalizedPhone;

        } else {
            $fail('Please enter a valid email or mobile number.');
        }
    }

    private function normalizePhone(string $mobile): string
    {
        $mobile = preg_replace('/[^0-9]/', '', $mobile);

        if (strlen($mobile) == 10 && $mobile[0] == '9') {
            return '+98' . $mobile;
        } elseif (strlen($mobile) == 11 && $mobile[0] == '0') {
            return '+98' . substr($mobile, 1);
        } elseif (strlen($mobile) == 13 && str_starts_with($mobile, '989')) {
            return '+' . $mobile;
        }

        return $mobile;
    }
}
