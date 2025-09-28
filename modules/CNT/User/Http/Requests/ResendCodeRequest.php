<?php

namespace CNT\User\Http\Requests;

use CNT\User\Rules\ResendCodeModelOREmailRule;
use Illuminate\Foundation\Http\FormRequest;

class ResendCodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected ?ResendCodeModelOREmailRule $resendCodeModelOREmailRule = null;

    public function rules(): array
    {
        $this->resendCodeModelOREmailRule = new ResendCodeModelOREmailRule();

        return [
            'email_or_mobile' => [
                'required',
                'string',
                $this->resendCodeModelOREmailRule,
            ],
            'key' => ['required', 'string'],
        ];
    }

    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);

        if ($this->resendCodeModelOREmailRule?->type === 'email') {
            $validated['email'] = $this->resendCodeModelOREmailRule->normalizedValue;
            $validated['type'] = 'email';
        } elseif ($this->resendCodeModelOREmailRule?->type === 'mobile') {
            $validated['mobile'] = $this->resendCodeModelOREmailRule->normalizedValue;
            $validated['type'] = 'mobile';
        }

        return $validated;
    }
}
