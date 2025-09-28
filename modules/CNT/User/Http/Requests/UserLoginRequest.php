<?php

namespace CNT\User\Http\Requests;

use CNT\User\Rules\UserLoginRule;
use Illuminate\Foundation\Http\FormRequest;

class UserLoginRequest extends FormRequest
{
    protected ?UserLoginRule $loginRule = null;

    public function rules(): array
    {
        $this->loginRule = new UserLoginRule();

        return [
            'email_or_mobile' => [
                'required',
                'string',
                $this->loginRule,
            ],
            'password' => [
                'required',
                'string',
                'min:8',
            ],
        ];
    }

    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);
        if ($this->loginRule?->type === 'email') {
            $validated['email'] = $this->loginRule->normalizedValue;
            $validated['type'] = 'email';
        } elseif ($this->loginRule?->type === 'mobile') {
            $validated['mobile'] = $this->loginRule->normalizedValue;
            $validated['type'] = 'mobile';
        }
        unset($validated['email_or_mobile']);
        return $validated;
    }
}
