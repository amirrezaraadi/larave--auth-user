<?php

namespace CNT\User\Http\Requests;

use CNT\User\Rules\CheckCodeRule;
use Illuminate\Foundation\Http\FormRequest;

class CheckCodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'digits:6', new CheckCodeRule($this->input('key'))],
            'key'  => ['required'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'لطفاً کد را وارد کنید.',
            'code.digits'   => 'کد باید دقیقاً ۶ رقم باشد.',
            'key.required'  => 'کلید معتبر ارسال نشده است.',
        ];
    }
}
