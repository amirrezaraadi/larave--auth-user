<?php

namespace CNT\User\Rules;

use Closure;
use CNT\User\Models\User;
use CNT\User\Services\CodeService;
use Illuminate\Contracts\Validation\ValidationRule;

class CheckCodeRule implements ValidationRule
{
    public function __construct(public string $key)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $user = User::query()->where('remember_token', $this->key)->first();

        if (! $user) {
            $fail('کاربر یافت نشد.');
            return;
        }
        $data = CodeService::get($user->id);

        if (!$data) {
            $fail('کد منقضی شده است.');
            return;
        }

        if ((int) $value !== (int) $data['code']) {
            $fail('کد وارد شده صحیح نمی‌باشد.');
            return;
        }

    }

}
