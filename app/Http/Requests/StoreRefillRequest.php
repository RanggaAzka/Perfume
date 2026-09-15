<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRefillRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:refills,name'],
            'fragrance_notes' => ['nullable', 'array'],
            'fragrance_notes.*' => ['exists:fragrance_notes,id'],
            'fragrance_note_positions' => ['nullable', 'array'],
            'fragrance_note_positions.*' => ['in:top,heart,base'],
        ];
    }
}
