<?php

namespace App\Http\Requests\Link;

use App\Enums\SocialNetwork;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLinkRequest extends FormRequest
{
    /**
     * Dono da página é checado no LinkService.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'network' => ['required', Rule::enum(SocialNetwork::class)],
            'title' => ['nullable', 'string', 'max:100'],
            'url' => ['required', 'string', 'max:2048', 'url:http,https'],
            'active' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'network.required' => 'Informe a rede social.',
            'network.enum' => 'Rede social inválida.',
            'title.max' => 'O título deve ter no máximo 100 caracteres.',
            'url.required' => 'Informe a URL do link.',
            'url.max' => 'A URL deve ter no máximo 2048 caracteres.',
            'url.url' => 'A URL deve começar com http:// ou https://.',
            'active.boolean' => 'Valor de ativação inválido.',
        ];
    }
}
