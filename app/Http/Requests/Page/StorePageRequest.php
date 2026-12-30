<?php

namespace App\Http\Requests\Page;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePageRequest extends FormRequest
{
    /**
     * Dono da página é checado no PageService.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['nullable', 'string', 'max:100'],
            'slug' => ['required', 'string', 'min:3', 'max:50', 'regex:/^[a-z0-9-]+$/', 'unique:pages,slug', Rule::notIn(User::RESERVED_USERNAMES)],
            'is_published' => ['sometimes', 'boolean'],
            'appearance' => ['nullable', 'array:background_color,text_color,button_color'],
            'appearance.*' => ['nullable', 'hex_color'],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.required' => 'Informe a URL da página.',
            'slug.regex' => 'A URL deve conter apenas letras minúsculas, números e hífens.',
            'slug.unique' => 'Esta URL já está em uso.',
            'slug.not_in' => 'Esta URL é reservada.',
            'appearance.array' => 'Personalização contém campos inválidos.',
            'appearance.*.hex_color' => 'A cor deve estar no formato hexadecimal (ex.: #1a2b3c).',
        ];
    }
}
