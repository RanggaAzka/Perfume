<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRefillRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('refills', 'name')->ignore($this->route('refill'))],
            'fragrance_notes' => ['nullable', 'array'],
            'fragrance_notes.*' => ['exists:fragrance_notes,id'],
            'fragrance_note_positions' => ['nullable', 'array'],
            'fragrance_note_positions.*' => ['in:top,heart,base'],
        ];
    }
}
