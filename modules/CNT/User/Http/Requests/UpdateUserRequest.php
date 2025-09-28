<?php

namespace CNT\User\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($this->user),
            ],
            'mobile' => [
                'required',
                Rule::unique('users', 'mobile')->ignore($this->user),
            ],
            'national_code' => [
                'required',
                Rule::unique('users', 'national_code')->ignore($this->user),
            ],
            'password' => ['nullable', 'string', 'min:6'],
            'status' => ['required'],
            'role' => ['nullable'],
        ];
    }
}
