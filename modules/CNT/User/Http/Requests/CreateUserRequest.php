<?php

namespace CNT\User\Http\Requests;

use CNT\User\Rules\UniqueUserFieldRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateUserRequest extends FormRequest
{

    public function authorize()
    {
//        return auth()->check() === true;
        return true;
    }

    public function rules()
    {
        return [
            'name' => ['required', 'string'],
            'email' => ['required', 'string', 'email', new UniqueUserFieldRule('email')],
            'mobile' => ['required', 'string',  new UniqueUserFieldRule('mobile')],
            'national_code' => ['required', 'string',  new UniqueUserFieldRule('national_code')],
            'password' => ['required', 'string', 'min:6'],
            'status' => ['required'],
            'role' => ['nullable', 'string'],
        ];
    }
}
