<?php

namespace CNT\User\Http\Requests;

use CNT\User\Rules\EmailOrPhoneRule;
use Illuminate\Foundation\Http\FormRequest;

class UserRegisterRequest extends FormRequest
{
    protected ?EmailOrPhoneRule $emailOrPhoneRule = null;

    public function rules(): array
    {
        $this->emailOrPhoneRule = new EmailOrPhoneRule();

        return [
            'email_or_mobile' => [
                'required',
                'string',
                $this->emailOrPhoneRule,
            ],
            'password' => [
                'required',
                'string',
                'min:8',
            ],
            'name' => ['required', 'string', 'max:255'],
        ];
    }

    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);

        if ($this->emailOrPhoneRule?->type === 'email') {
            $validated['email'] = $this->emailOrPhoneRule->normalizedValue;
            $validated['type'] = 'email';
        } elseif ($this->emailOrPhoneRule?->type === 'mobile') {
            $validated['mobile'] = $this->emailOrPhoneRule->normalizedValue;
            $validated['type'] = 'mobile';
        }

        unset($validated['email_or_mobile']);

        return $validated;
    }
}
