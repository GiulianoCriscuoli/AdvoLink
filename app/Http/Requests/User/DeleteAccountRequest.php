<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class DeleteAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        if ($this->user()->password === null) {
            return [];
        }

        return [
            'password' => ['required', 'string', 'current_password:sanctum'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($this->user()->password === null) {
                    $validator->errors()->add('password', 'Defina uma senha antes de excluir a conta.');
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'password.required' => 'Informe sua senha para excluir a conta.',
            'password.current_password' => 'Senha incorreta.',
        ];
    }
}
