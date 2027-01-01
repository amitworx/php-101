<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class BrewRequest extends FormRequest
{
    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'tea' => ['required', 'string', Rule::in(array_keys(config('tea.teas')))],
            'cups' => ['required', 'integer', 'between:1,12'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return ['cups.between' => 'Our pot holds 1 to 12 cups.'];
    }
}
